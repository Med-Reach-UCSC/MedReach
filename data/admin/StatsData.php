<?php
require_once __DIR__ . '/../../config/database.php';

function mr_stats_totals(): array
{
  return mr_db()->query(
    "SELECT
       (SELECT COUNT(*) FROM PHARMACY WHERE status = 'active') AS pharmacies,
       (SELECT COUNT(*) FROM PHARMACY WHERE status = 'pending') AS pharmacies_pending,
       (SELECT COUNT(DISTINCT city) FROM PHARMACY WHERE status = 'active') AS cities,
       (SELECT COUNT(*) FROM PRESCRIPTION) AS prescriptions,
       (SELECT COUNT(*) FROM PRESCRIPTION WHERE status = 'pending') AS prescriptions_pending,
       (SELECT COUNT(*) FROM BROADCAST WHERE status = 'quoted') AS quotes,
       (SELECT COUNT(*) FROM BROADCAST WHERE status = 'withdrawn') AS quotes_withdrawn,
       (SELECT COUNT(*) FROM DELIVERY WHERE status = 'delivered') AS delivered,
       (SELECT COALESCE(SUM(cod_amount), 0) FROM DELIVERY WHERE status = 'delivered') AS cash_collected,
       (SELECT COUNT(*) FROM SUPPORT_TICKET WHERE status = 'open') AS tickets_open,
       (SELECT COUNT(*) FROM `USER` WHERE status = 'pending') AS users_pending"
  )->fetch_assoc();
}

function mr_stats_count_by(string $sql): array
{
  return array_column(mr_db()->query($sql)->fetch_all(MYSQLI_ASSOC), 'n', 'k');
}

function mr_stats_users_by_role(): array
{
  return mr_stats_count_by("SELECT role AS k, COUNT(*) AS n FROM `USER` WHERE status = 'active' GROUP BY role");
}

function mr_stats_deliveries_by_status(): array
{
  return mr_stats_count_by('SELECT status AS k, COUNT(*) AS n FROM DELIVERY GROUP BY status');
}

function mr_stats_pharmacies_by_city(): array
{
  return mr_stats_count_by(
    "SELECT city AS k, COUNT(*) AS n FROM PHARMACY WHERE status = 'active' GROUP BY city ORDER BY n DESC, city LIMIT 5"
  );
}

function mr_stats_prescriptions_by_month(): array
{
  return mr_stats_count_by(
    "SELECT DATE_FORMAT(created_at, '%Y-%m') AS k, COUNT(*) AS n FROM PRESCRIPTION
     WHERE created_at >= DATE_FORMAT(CURDATE() - INTERVAL 5 MONTH, '%Y-%m-01') GROUP BY k ORDER BY k"
  );
}

function mr_stats_median_response_minutes(): ?int
{
  $rows = mr_db()->query(
    'SELECT TIMESTAMPDIFF(MINUTE, p.created_at, b.responded_at) AS m
     FROM BROADCAST b JOIN PRESCRIPTION p ON p.prescription_id = b.prescription_id
     ORDER BY m'
  )->fetch_all(MYSQLI_NUM);
  return $rows ? (int) $rows[intdiv(count($rows), 2)][0] : null;
}
