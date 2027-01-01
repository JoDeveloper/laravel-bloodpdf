<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F994 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$t0 = F992::run($l0);
$l2 = $t0;
$t1 = (__s32($l2) < __s32(0));
if ($t1) { break 1; }
$l0 = (($l2 === 170)) ? 4294967295 : ((($l2 > 203)) ? 4294967295 : $l2);
break 2;
} while (false);
do {
$t2 = F66::run($l0, 1240776);
$t3 = (($t2 & 1) === 0);
if ($t3) { break 1; }
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 463);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, 1073246);
$t4 = F63::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l2 = $t4;
$t5 = ($l2 > 27);
if ($t5) { break 1; }
$l0 = ($l2 + 300) & 0xFFFFFFFF;
break 2;
} while (false);
$t6 = __loadI32($l0);
$t7 = __loadI64($l0 + 16);
$l3 = $t7;
$l2 = (int)(($l3 < -6917529027641081856));
$l4 = ($l2) ? $l0 : $t6;
do {
do {
$t8 = __loadI64($l0 + 8);
$l5 = ($l2) ? ((__shru64($l3, 56)) & 31) : $t8;
$l3 = __add64($l5, -11);
$t9 = !__ltu64(4, $l3);
if ($t9) { break 1; }
$t10 = ($l5 !== 21);
if ($t10) { break 2; }
$t11 = F21::run($l4, 1051879, 21);
$t12 = $t11;
if ($t12) { break 2; }
$l0 = 232;
break 3;
} while (false);
do {
do {
$t13 = ($l3 & 0xFFFFFFFF);
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 3; } elseif ($t13 === 2) { break 3; } elseif ($t13 === 3) { break 3; } elseif ($t13 === 4) { break 1; } else { break 2; }
} while (false);
$t14 = F21::run($l4, 1054203, 15);
$t15 = $t14;
if ($t15) { break 2; }
$l0 = 230;
break 3;
} while (false);
$t16 = F21::run($l4, 1058223, 11);
$t17 = $t16;
if ($t17) { break 1; }
$l0 = 231;
break 2;
} while (false);
$l0 = 4294967295;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}
}
