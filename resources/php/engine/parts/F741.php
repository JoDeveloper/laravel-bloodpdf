<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F741 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI328U($l1 + 102);
$t1 = ($t0 === 3);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 4376);
$t3 = __loadI32($l1 + 84);
$l5 = $t3;
$t4 = !__ltu64($l5, $t2);
if ($t4) { break 2; }
$t5 = __loadI32($l0 + 4368);
$l5 = ($t5 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t6 = __loadI64((($l5 + 1320) & 0xFFFFFFFF));
$l6 = $t6;
$t7 = __loadI64((($l5 + 1312) & 0xFFFFFFFF));
$t8 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t7) === 0);
if ($t8) { break 1; }
$t9 = __loadI64($l0 + 5432);
$l6 = $t9;
$t10 = __loadI32($l1 + 92);
$l1 = $t10;
$t11 = !__ltu64($l1, $l6);
if ($t11) { break 3; }
$t12 = __loadI32($l0 + 5424);
$l5 = $t12;
$t13 = __loadI328U((((($l5 + (__mul32($l1, 696))) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF));
$t14 = $t13;
if ($t14) { break 1; }
do {
$t15 = __loadI64($l0 + 5440);
$t16 = ($t15 !== 0);
if ($t16) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F148::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 3798015147);
$t17 = __loadI32($l4 + 8);
$l5 = $t17;
$t18 = __loadI64($l4 + 16);
$l6 = $t18;
$t19 = __loadI64($l4 + 24);
__storeI64($l0 + 5440, $t19);
__storeI64($l0 + 5432, $l6);
__storeI32($l0 + 5428, 0);
__storeI32($l0 + 5424, $l5);
} while (false);
$l1 = ($l5 + (__mul32($l1, 696))) & 0xFFFFFFFF;
__storeF64((($l1 + 328) & 0xFFFFFFFF), $l3);
__storeI32((($l1 + 320) & 0xFFFFFFFF), $l2);
__storeI328((($l1 + 312) & 0xFFFFFFFF), 1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1899007573, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1899007573, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
