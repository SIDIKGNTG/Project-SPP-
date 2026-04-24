<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Procedure
        DB::unprepared('
            DROP PROCEDURE IF EXISTS GetMonthlyReport;
            CREATE PROCEDURE GetMonthlyReport(IN p_month VARCHAR(20), IN p_year VARCHAR(4))
            BEGIN
                SELECT p.id, s.name as student_name, c.name as class_name, p.amount_paid, p.payment_date, st.name as staff_name
                FROM payments p
                JOIN students s ON p.nisn = s.nisn
                JOIN classes c ON s.class_id = c.id
                JOIN staff st ON p.staff_id = st.id
                WHERE p.month_paid = p_month AND p.year_paid = p_year;
            END;
        ');

        // Function
        DB::unprepared('
            DROP FUNCTION IF EXISTS CalculateRemainingSPP;
            CREATE FUNCTION CalculateRemainingSPP(p_nisn VARCHAR(10)) RETURNS INT
            DETERMINISTIC
            BEGIN
                DECLARE total_spp INT;
                DECLARE total_paid INT;
                DECLARE remaining INT;
                
                SELECT sp.nominal * 12 INTO total_spp 
                FROM students s 
                JOIN spps sp ON s.spp_id = sp.id 
                WHERE s.nisn = p_nisn LIMIT 1;
                
                SELECT COALESCE(SUM(amount_paid), 0) INTO total_paid 
                FROM payments 
                WHERE nisn = p_nisn;
                
                SET remaining = total_spp - total_paid;
                IF remaining < 0 THEN
                    SET remaining = 0;
                END IF;
                
                RETURN remaining;
            END;
        ');

        // Trigger
        DB::unprepared('
            DROP TRIGGER IF EXISTS CheckPaymentAmount;
            CREATE TRIGGER CheckPaymentAmount
            BEFORE INSERT ON payments
            FOR EACH ROW
            BEGIN
                DECLARE spp_nominal INT;
                
                SELECT nominal INTO spp_nominal 
                FROM spps 
                WHERE id = NEW.spp_id;
                
                IF NEW.amount_paid > spp_nominal THEN
                    SIGNAL SQLSTATE "45000"
                    SET MESSAGE_TEXT = "Payment amount cannot exceed SPP nominal";
                END IF;
            END;
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS GetMonthlyReport;');
        DB::unprepared('DROP FUNCTION IF EXISTS CalculateRemainingSPP;');
        DB::unprepared('DROP TRIGGER IF EXISTS CheckPaymentAmount;');
    }
};
