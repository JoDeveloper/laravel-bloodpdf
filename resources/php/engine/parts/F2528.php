<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2528 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = __loadI64($l0 + 376);
$l4 = $t0;
do {
do {
do {
do {
do {
do {
$t1 = __ltu64($l2, $l3);
if ($t1) { break 1; }
$l1 = 0;
$l3 = 0;
break 2;
} while (false);
$l5 = __sub64($l3, $l2);
F2544::run($l0, $l5);
$t2 = __loadI64($l1 + 16);
$l6 = $t2;
$t3 = __loadI64($l1 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l6 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t3;
$t4 = __ltu64($l6, $l3);
if ($t4) { break 2; }
$t5 = __loadI32($l1);
$l7 = ($l7) ? $l1 : $t5;
$l1 = ($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI328S($l1);
$t7 = (__s32($t6) <= __s32(4294967231));
if ($t7) { break 3; }
do {
$t8 = ($l3 === $l6);
if ($t8) { break 1; }
$t9 = __loadI328S((($l7 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = (__s32($t9) <= __s32(4294967231));
if ($t10) { break 5; }
} while (false);
F98::run(($l0 + 368) & 0xFFFFFFFF, $l1, $l5);
$t11 = __loadI64($l0 + 376);
$l2 = $t11;
$l3 = __sub64($l2, $l4);
$l1 = (int)(__ltu64($l2, $l3));
} while (false);
$t12 = $l1 & 1;
if ($t12) { break 4; }
$t13 = __loadI32($l0 + 544);
$t14 = F2531::run($l0, 3, 0, (int)(($t13 !== 0)), ($l4 & 0xFFFFFFFF), ($l3 & 0xFFFFFFFF));
return;
} while (false);
F48::run(304055153, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(304055153, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(304055153, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(304055153, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
