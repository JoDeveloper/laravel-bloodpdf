<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2125 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (($l1 < 43799)) ? 0 : 8;
$t0 = $l3;
$l3 = $l3 | 4;
$t1 = __loadI32((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1249348) & 0xFFFFFFFF));
$l3 = (($l1 < $t1)) ? $t0 : $l3;
$t2 = $l3;
$l3 = $l3 | 2;
$t3 = __loadI32((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1249348) & 0xFFFFFFFF));
$l3 = (($l1 < $t3)) ? $t2 : $l3;
$t4 = $l3;
$l3 = $l3 | 1;
$t5 = __loadI32((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 1249348) & 0xFFFFFFFF));
$l4 = (((($l1 < $t5)) ? $t4 : $l3) & 0xFFFFFFFF);
$t6 = __loadI6416U((((($l4 << (1 & 31)) & 0xFFFFFFFF) + 1249412) & 0xFFFFFFFF));
__storeI64($l2 + 8, $t6);
$t7 = __loadI6432U((((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1249348) & 0xFFFFFFFF));
$l5 = $t7;
$t8 = __loadI64($l0 + 16);
$l3 = $t8;
$t9 = __loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t9;
$t10 = __loadI32($l0);
$l0 = ($l4) ? $l0 : $t10;
$l6 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = 0;
$t11 = __loadI64($l2 + 8);
$t12 = !__ltu64($t11, $l3);
if ($t12) { break 2; }
$t13 = F2582::run($l0, $l3, ($l2 + 8) & 0xFFFFFFFF);
$l7 = $t13;
$t14 = F2582::run($l0, $l3, ($l2 + 8) & 0xFFFFFFFF);
$l8 = $t14;
$l5 = __add64($l7, $l5);
$t15 = __ltu64($l6, $l5);
if ($t15) { break 2; }
$l7 = __add64($l5, $l8);
$l5 = __add64($l7, 1);
$t16 = __ltu64($l7, $l6);
if ($t16) { continue 1; }
break;
}
$l1 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
