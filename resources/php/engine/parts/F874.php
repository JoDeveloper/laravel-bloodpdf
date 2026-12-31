<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F874 {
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
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 24);
$l3 = $t0;
$l4 = (int)(__ltu64(4095, $l3));
$t1 = __loadI64($l1 + 16);
$l5 = $t1;
$t2 = __loadI64($l1 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t2;
$l7 = (int)(($l6 !== 0));
$l8 = $l4 & $l7;
do {
$t3 = $l4;
if ($t3) { break 1; }
$t4 = ($l7 === 0);
if ($t4) { break 1; }
do {
do {
$l9 = __sub64(4096, $l3);
$t5 = !__ltu64($l9, $l6);
if ($t5) { break 1; }
$t6 = __loadI32($l1);
$l4 = (($l5 < -6917529027641081856)) ? $l1 : $t6;
$l1 = ((($l4 - (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4096) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = 1;
$t7 = ($l9 === 0);
if ($t7) { break 4; }
do {
$t8 = __loadI328S($l1);
$t9 = (__s32($t8) > __s32(4294967231));
if ($t9) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l9 = __add64($l9, -1);
continue 2;
} while (false);
break;
}
$t10 = __loadI328S($l4);
$t11 = (__s32($t10) <= __s32(4294967231));
if ($t11) { break 2; }
__storeI64($l2 + 24, -5764607523034234880);
__storeI64($l2 + 16, $l9);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l4);
F89::run($l0, ($l2 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
F89::run($l0, $l1);
$l8 = 0;
break 2;
} while (false);
F46::run(874265619, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l8;
}
}
