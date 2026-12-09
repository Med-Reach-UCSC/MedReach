<?php
require_once __DIR__ . '/../../data/admin/StatsData.php';

function mr_public_stats(): array
{
  try {
    [$t, $median] = [mr_stats_totals(), mr_stats_median_response_minutes()];
  } catch (mysqli_sql_exception) {
    [$t, $median] = [['pharmacies' => 0, 'cities' => 0, 'prescriptions' => 0], null];
  }
  return [
    ['Registered pharmacies', number_format($t['pharmacies'])],
    ['Cities covered', number_format($t['cities'])],
    ['Prescriptions received', number_format($t['prescriptions'])],
    ['Median pharmacy reply', $median === null ? '—' : "$median min"],
  ];
}

function mr_admin_stats(): array
{
  $months = [];
  for ($i = 5; $i >= 0; $i--) {
    $months[date('Y-m', strtotime("first day of -$i month"))] = 0;
  }
  return [
    'totals'     => mr_stats_totals(),
    'median'     => mr_stats_median_response_minutes(),
    'roles'      => mr_stats_users_by_role() + array_fill_keys(['patient', 'pharmacist', 'delivery', 'admin'], 0),
    'deliveries' => mr_stats_deliveries_by_status() + array_fill_keys(['available', 'assigned', 'picked_up', 'delivered'], 0),
    'cities'     => mr_stats_pharmacies_by_city(),
    'months'     => array_merge($months, array_intersect_key(mr_stats_prescriptions_by_month(), $months)),
  ];
}
