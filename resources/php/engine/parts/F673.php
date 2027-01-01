<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F673 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$l5 = __add64($l4, 1);
$t2 = __loadI64($l1 + 16);
$l2 = $t2;
$t3 = __loadI64($l1 + 8);
$l6 = (int)(($l2 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l2, 56)) & 31) : $t3;
$l8 = ($l7 & 0xFFFFFFFF);
$t4 = __loadI32($l1);
$l9 = ($l6) ? $l1 : $t4;
$t5 = __loadI32($l0);
$l6 = ($l3) ? $l0 : $t5;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l10;
$l12 = ($l11 & 0xFFFFFFFF);
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l10;
$t6 = __ltu64($l4, $l2);
if ($t6) { break 3; }
do {
$l3 = (int)(($l4 === $l2));
$t7 = ($l3 === 0);
if ($t7) { break 1; }
$l10 = $l5;
$l13 = $l4;
break 3;
} while (false);
$t8 = __loadI328U($l0);
$l1 = $t8;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l10 = __add64($l2, 1);
$l1 = ($l1 + 4294967287) & 0xFFFFFFFF;
$t9 = ($l1 > 23);
if ($t9) { continue 1; }
$t10 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t10) { continue 1; }
break;
}
$l13 = __add64($l10, -1);
} while (false);
$t11 = !__ltu64($l11, $l13);
if ($t11) { continue 2; }
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$t12 = __loadI328S($l0);
$t13 = (__s32($t12) <= __s32(4294967231));
if ($t13) { break 3; }
do {
$t14 = $l3;
if ($t14) { break 1; }
$t15 = __loadI328S((($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (__s32($t15) <= __s32(4294967231));
if ($t16) { break 5; }
} while (false);
$t17 = ((__sub64($l13, $l11)) !== $l7);
if ($t17) { continue 2; }
$t18 = F21::run($l0, $l9, $l8);
$t19 = $t18;
if ($t19) { continue 2; }
} while (false);
break;
}
$s0 = (int)(!__ltu64($l4, $l2));
return $s0;
} while (false);
F52::run(807388853, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(807388853, 45);
throw new \RuntimeException('wasm trap: unreachable');
}
}
