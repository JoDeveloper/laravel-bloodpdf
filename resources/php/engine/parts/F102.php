<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F102 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 8, 5);
__storeI32($l2 + 4, 0);
__storeI32($l2, 273780);
__storeI64($l2 + 16, 0);
F89::run($l0, $l2);
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 16);
$l3 = $t1;
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? $l1 : $t0;
do {
do {
do {
$t2 = __loadI64($l1 + 8);
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t2;
$t3 = ($l3 !== 0);
if ($t3) { break 1; }
__storeI64($l2 + 32, 0);
__storeI32($l2 + 24, $l5);
__storeI64($l2 + 40, 0);
break 2;
} while (false);
$t4 = __loadI328S($l5);
$t5 = (__s32($t4) < __s32(4294967232));
if ($t5) { break 2; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l3);
__storeI32($l2 + 24, $l5);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = F112::run(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t6;
$t7 = ($l1 === 1114112);
if ($t7) { break 2; }
do {
$t8 = ($l1 <= 65535);
if ($t8) { break 1; }
F115::run($l0, (((($l1 + 67043328) & 0xFFFFFFFF) >> (10 & 31)) + 4294957056) & 0xFFFFFFFF);
$l1 = ($l1 & 1023) | 4294958080;
} while (false);
F115::run($l0, $l1);
continue 1;
}
} while (false);
F88::run($l0, 62);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F46::run(36035052, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
