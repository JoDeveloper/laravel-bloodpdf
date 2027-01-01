<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2377 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l6 = 0;
do {
$t0 = __loadF64($l2 + 8);
$l7 = $t0;
$l8 = $l7 + (0.01);
$t1 = ($l8 >= $l5);
if ($t1) { break 1; }
do {
$t2 = __ltu64(4096, $l4);
if ($t2) { break 1; }
$l9 = __sub64($l4, $l3);
$l4 = (__ltu64($l4, $l9)) ? 0 : $l9;
$l9 = __sub64($l1, $l3);
$l1 = __add64(((__ltu64($l1, $l9)) ? 0 : $l9), 1);
$t3 = __loadF64($l2);
$l5 = $t3;
$l10 = $l5 + (0.01);
$l0 = ($l0 + (((($l3 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = __loadF64($l2 + 24);
$l11 = ($l7 + $t4) + (-0.01);
$t5 = __loadF64($l2 + 16);
$l7 = ($l5 + $t5) + (-0.01);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l0;
$t6 = ($l4 === 0);
if ($t6) { break 3; }
do {
$l1 = __add64($l1, -1);
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$l4 = __add64($l4, -1);
$l0 = ($l2 + 32) & 0xFFFFFFFF;
$t8 = __loadF64($l2);
$l5 = $t8;
$t9 = __loadF64((($l2 + 16) & 0xFFFFFFFF));
$t10 = (((int)(($l10 < ($l5 + $t9)))) === 0);
if ($t10) { continue 2; }
$t11 = (((int)(($l5 < $l7))) === 0);
if ($t11) { continue 2; }
$t12 = __loadF64((($l2 + 8) & 0xFFFFFFFF));
$l5 = $t12;
$t13 = __loadF64((($l2 + 24) & 0xFFFFFFFF));
$t14 = (((int)(($l8 < ($l5 + $t13)))) === 0);
if ($t14) { continue 2; }
$t15 = ($l5 < $l11);
if ($t15) { break 3; }
continue 2;
} while (false);
break;
}
F48::run(1535256983, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 1;
} while (false);
return $l6;
}
}
