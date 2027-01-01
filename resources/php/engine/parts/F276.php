<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F276 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = 0;
do {
$l3 = $l1 & 65535;
$t0 = ($l3 === 65535);
if ($t0) { break 1; }
$l2 = 500;
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t2 = ($l3 >= $t1);
if ($t2) { break 1; }
$t3 = F1307::run($l0, $l1);
$l2 = $t3;
if (($addr = $l0 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$l0 = $l2 & 65535;
$l2 = 0;
$t6 = F1251::run(__fdiv((((float)$l0) * (1000.0)), ((float)$l1)));
$l4 = $t6;
$t7 = ($l4 < (0.0));
if ($t7) { break 1; }
$l2 = (($l4 > (65535.0))) ? 4294967295 : ((($l4 != $l4)) ? 0 : (__sat_u32((__fmin((__fmax($l4, (0.0))), (65535.0))))));
} while (false);
return $l2;
}
}
