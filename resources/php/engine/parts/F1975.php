<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1975 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
$t0 = ($l0 === 4294967295);
if ($t0) { break 1; }
$t1 = !(($l0 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l3 = 1;
$l0 = ($l1 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 !== 2294967296);
if ($t3) { break 1; }
if (($addr = $l0 + 648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 248) & 0xFFFFFFFF));
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
$t8 = __loadI64((($l0 + 200) & 0xFFFFFFFF));
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = __loadI64((($l0 + 464) & 0xFFFFFFFF));
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
$t12 = __loadI64((($l0 + 488) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
if (($addr = $l0 + 691) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = $t14;
if ($t15) { break 1; }
if (($addr = $l0 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 > (0.5));
if ($t17) { break 1; }
if (($addr = $l0 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 > (0.5));
if ($t19) { break 1; }
$l3 = 0;
} while (false);
return $l3;
}
}
