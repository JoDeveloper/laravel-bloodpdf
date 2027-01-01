<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1668 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = ($l5 > 255);
if ($t0) { break 1; }
$l0 = ($l0 + 92) & 0xFFFFFFFF;
$l6 = ($l5 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === 0);
if ($t1) { break 2; }
$l7 = 1;
do {
$t2 = __loadI32($l0);
$l5 = $t2;
$t3 = ($l5 === 4294967295);
if ($t3) { break 1; }
$t4 = !__ltu64($l5, $l4);
if ($t4) { break 1; }
$t5 = __loadI32((((($l3 + (__mul32($l5, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l7 = (int)(($t5 === 2294967296));
} while (false);
do {
$t6 = __loadI64($l2 + 264);
$t7 = __loadI32((($l0 + 4294967288) & 0xFFFFFFFF));
$l8 = $t7;
$t8 = !__ltu64($l8, $t6);
if ($t8) { break 1; }
$l5 = 1;
$t9 = ($l7 === 0);
if ($t9) { break 4; }
do {
$t10 = __loadI32($l2 + 256);
$l7 = ($t10 + (__mul32($l8, 3128))) & 0xFFFFFFFF;
$t11 = __loadI328U((($l7 + 3036) & 0xFFFFFFFF));
$l8 = $t11;
$t12 = ($l8 > 4);
if ($t12) { break 1; }
$t13 = ((1 << ($l8 & 31)) & 0xFFFFFFFF) & 22;
if ($t13) { break 5; }
} while (false);
$t14 = __loadI328U($l7 + 3087);
$t15 = $t14;
if ($t15) { break 4; }
$l5 = 1;
$t16 = F1630::run($l7, 2294967296);
$t17 = $t16 & 1;
if ($t17) { break 4; }
do {
$t18 = __loadI64((($l0 + 4294967244) & 0xFFFFFFFF));
$l9 = $t18;
$t19 = ($l9 === 0);
if ($t19) { break 1; }
$l5 = 1;
$t20 = __loadI32((($l0 + 4294967236) & 0xFFFFFFFF));
$t21 = F1668::run($t20, $l9, $l2, $l3, $l4, $l6);
$t22 = $t21 & 1;
if ($t22) { break 5; }
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(580638055, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
return $l5;
}
}
