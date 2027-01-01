<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F405 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI32($l1 + 92);
$l3 = $t0;
$t1 = ($l3 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 6312);
$t3 = !__ltu64($l3, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 6304);
$l3 = ($t4 + (__mul32($l3, 696))) & 0xFFFFFFFF;
$t5 = __loadI32((($l3 + 676) & 0xFFFFFFFF));
$l4 = $t5;
$t6 = ($l4 === 4294967295);
if ($t6) { break 1; }
__storeI32($l0 + 6864, $l4);
$t7 = __loadI32((($l3 + 680) & 0xFFFFFFFF));
__storeI32($l0 + 6868, $t7);
break 2;
} while (false);
$t8 = __loadI64($l0 + 5256);
$t9 = __loadI32($l1 + 84);
$l3 = $t9;
$t10 = !__ltu64($l3, $t8);
if ($t10) { break 1; }
$t11 = __loadI32($l0 + 5248);
$l4 = ($t11 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t12 = __loadI328U((($l4 + 3027) & 0xFFFFFFFF));
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI32((($l4 + 3024) & 0xFFFFFFFF));
__storeI32($l0 + 6888, $t14);
$l0 = ($l0 + 4992) & 0xFFFFFFFF;
F500::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l3);
__storeI32($l2 + 3032, 0);
$t15 = F139::run($l0, ($l2 + 8) & 0xFFFFFFFF);
__storeI32($l1 + 84, $t15);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 3136) & 0xFFFFFFFF;
}
}
