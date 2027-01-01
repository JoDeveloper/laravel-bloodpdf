<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2295 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F1322::run(($l0 + 1048) & 0xFFFFFFFF);
F64::run(($l0 + 1112) & 0xFFFFFFFF);
F64::run(($l0 + 1136) & 0xFFFFFFFF);
F2806::run($l0);
F622::run(($l0 + 792) & 0xFFFFFFFF);
F2807::run(($l0 + 1160) & 0xFFFFFFFF);
F2807::run(($l0 + 1184) & 0xFFFFFFFF);
F1941::run(($l0 + 1208) & 0xFFFFFFFF);
F2808::run(($l0 + 1232) & 0xFFFFFFFF);
F2807::run(($l0 + 1256) & 0xFFFFFFFF);
F2807::run(($l0 + 1280) & 0xFFFFFFFF);
F2809::run(($l0 + 1304) & 0xFFFFFFFF);
if (($addr = $l0 + 1328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t0, $t1, $t2);
F316::run(($l0 + 920) & 0xFFFFFFFF);
F2810::run(($l0 + 1352) & 0xFFFFFFFF);
F2807::run(($l0 + 1376) & 0xFFFFFFFF);
F2807::run(($l0 + 1400) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI6432U($l0 + 1424);
F85::run($t5);
} while (false);
do {
if (($addr = $l0 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0 + 1448);
F85::run($t8);
} while (false);
F1941::run(($l0 + 1472) & 0xFFFFFFFF);
F2811::run(($l0 + 1496) & 0xFFFFFFFF);
F2811::run(($l0 + 1520) & 0xFFFFFFFF);
F721::run(($l0 + 1544) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l0 + 1568);
F85::run($t11);
} while (false);
}
}
