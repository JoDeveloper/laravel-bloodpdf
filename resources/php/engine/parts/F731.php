<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F731 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l2 = $t1;
$t2 = !__ltu64($l2, $t0);
if ($t2) { break 1; }
do {
$t3 = __loadI32($l1 + 256);
$t4 = __loadI328U((((($t3 + (__mul32($l2, 3128))) & 0xFFFFFFFF) + 3071) & 0xFFFFFFFF));
$t5 = $t4;
if ($t5) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t6 = __loadI64($l0 + 40);
$l3 = $t6;
$l4 = INF;
$l5 = 0.0;
$l6 = 0;
$l7 = INF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ((__mul32((($l6 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === $l6);
if ($t7) { break 2; }
$l6 = __add64($l6, 1);
$t8 = __loadI32($l0 + 32);
$l8 = $t8;
$l9 = ($l8 + $l2) & 0xFFFFFFFF;
$l10 = ($l2 + 104) & 0xFFFFFFFF;
$l2 = $l10;
$t9 = __loadI32($l9);
$t10 = F732::run($t9, $l1);
$t11 = $t10 & 1;
if ($t11) { continue 1; }
break;
}
do {
$l2 = ((($l8 + $l10) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$t12 = __loadF64($l2 + 8);
$l11 = $t12;
$t13 = (((int)(($l11 < $l4))) === 0);
if ($t13) { break 1; }
$t14 = __loadF64($l2 + 24);
$l7 = $l11 + $t14;
$l4 = $l11;
} while (false);
$t15 = F152::run($l5, $l11);
$l5 = $t15;
continue 2;
} while (false);
break;
}
$s0 = (int)(($l5 >= ($l7 + (-1.0))));
return $s0;
} while (false);
F48::run(698144308, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
