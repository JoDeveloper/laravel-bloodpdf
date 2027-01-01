<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2529 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = __add64(((($l1 < -6917529027641081856)) ? ((__shru64($l1, 56)) & 31) : $t1), -5);
$t2 = __ltu64(3, $l2);
if ($t2) { break 1; }
do {
do {
$t3 = ($l2 & 0xFFFFFFFF);
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 2; } else { break 1; }
} while (false);
$t4 = __loadI32($l0);
$t5 = F21::run((($l1 < -6917529027641081856)) ? $l0 : $t4, 1058432, 5);
$t6 = $t5;
if ($t6) { break 2; }
break 3;
} while (false);
$t7 = __loadI32($l0);
$t8 = __loadI64(((($l1 < -6917529027641081856)) ? $l0 : $t7));
$t9 = ($t8 === 7018141357218227572);
if ($t9) { break 2; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
return 1;
}
}
