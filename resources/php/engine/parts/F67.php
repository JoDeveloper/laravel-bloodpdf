<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F67 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
$l6 = 0;
$l7 = 1097345;
do {
do {
do {
do {
$t0 = __ltu64($l2, $l3);
if ($t0) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = 0;
$t1 = __loadI64($l1 + 16);
$l9 = $t1;
$t2 = __loadI64($l1 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l9 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t2;
$t3 = !__ltu64($l2, $l9);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l6 = ($l10) ? $l1 : $t4;
$l1 = ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI328S($l1);
$t6 = (__s32($t5) <= __s32(4294967231));
if ($t6) { break 2; }
$l5 = (__ltu64($l3, $l9)) ? $l3 : $l9;
do {
$t7 = !__ltu64($l3, $l9);
if ($t7) { break 1; }
$t8 = __loadI328S((($l6 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = (__s32($t8) <= __s32(4294967231));
if ($t9) { break 4; }
} while (false);
F645::run(($l4 + 8) & 0xFFFFFFFF, $l1, __sub64($l5, $l2), 876632365);
$t10 = __loadI64($l4 + 24);
$l8 = $t10;
$t11 = __loadI64($l4 + 16);
$l5 = $t11;
$t12 = __loadI32($l4 + 12);
$l6 = $t12;
$t13 = __loadI32($l4 + 8);
$l7 = $t13;
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F52::run(438316182, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(438316182, 23);
throw new \RuntimeException('wasm trap: unreachable');
}
}
