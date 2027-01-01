<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1749 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = F1514::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 1368) & 0xFFFFFFFF));
$l2 = $t2;
$t3 = ($l2 === 2);
if ($t3) { break 1; }
do {
$t4 = ($l2 !== 3);
if ($t4) { break 1; }
$t5 = __loadF64((($l0 + 1360) & 0xFFFFFFFF));
$t6 = ($t5 != (0.0));
if ($t6) { break 2; }
} while (false);
$t7 = __loadI328U((($l0 + 1416) & 0xFFFFFFFF));
$l2 = $t7;
$t8 = ($l2 === 2);
if ($t8) { break 1; }
do {
$t9 = ($l2 !== 3);
if ($t9) { break 1; }
$t10 = __loadF64((($l0 + 1408) & 0xFFFFFFFF));
$t11 = ($t10 != (0.0));
if ($t11) { break 2; }
} while (false);
if (($addr = $l0 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = __loadI64((($l0 + 1336) & 0xFFFFFFFF));
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
do {
if (($addr = $l0 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = (($t16 & 6) !== 2);
if ($t17) { break 1; }
$t18 = $l2;
if ($t18) { break 2; }
} while (false);
if (($addr = $l0 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l1 = (int)((($t19 & 28) === 4));
} while (false);
return $l1;
}
}
