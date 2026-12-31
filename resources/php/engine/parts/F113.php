<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F113 {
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F88::run($l0, 40);
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l3 = $l5;
$t2 = __loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l4 = $l6;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
do {
$t4 = __loadI328U($l4);
$l7 = $t4;
$t5 = (((($l7 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t5) { break 1; }
$l7 = $l7 & 255;
$t6 = ((($l7 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t6) { break 1; }
$l3 = __add64($l3, -1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t7 = ($l7 !== 92);
if ($t7) { continue 2; }
} while (false);
break;
}
$t8 = __loadI328S($l6);
$t9 = (__s32($t8) <= __s32(4294967231));
if ($t9) { break 3; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l5);
__storeI32($l2 + 8, $l6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = F112::run(($l2 + 8) & 0xFFFFFFFF);
$l4 = $t10;
$t11 = ($l4 === 1114112);
if ($t11) { break 3; }
F114::run($l0, $l4);
continue 1;
}
} while (false);
F89::run($l0, $l1);
} while (false);
F88::run($l0, 41);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F46::run(1814869432, 45);
throw new \RuntimeException('wasm trap: unreachable');
}
}
