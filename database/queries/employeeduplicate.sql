SELECT 
    employee_id, 
    COUNT(*) AS duplicate_count
FROM public.users
GROUP BY employee_id
HAVING COUNT(*) > 1;
