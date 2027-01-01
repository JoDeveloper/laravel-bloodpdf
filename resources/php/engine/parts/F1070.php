<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1070 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = __add64($l2, 1);
$l4 = (__ltu64($l3, $l1)) ? $l3 : $l1;
$l5 = (__ltu64($l1, $l2)) ? $l2 : $l1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !__ltu64($l2, $l4);
if ($t0) { break 2; }
$t1 = ($l2 === $l5);
if ($t1) { break 3; }
$l6 = ($l0 + (((($l2 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t2 = __loadI64($l6 + 8);
$l7 = $t2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ((__mul32((($l3 & 0xFFFFFFFF)), 28)) + 22) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l7 === $l3);
if ($t3) { break 2; }
$l3 = __add64($l3, 1);
$t4 = __loadI32($l6);
$l9 = ($t4 + $l8) & 0xFFFFFFFF;
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$t5 = __loadI6416U($l9);
$l10 = $t5;
$t6 = __ltu64($l10, 2);
if ($t6) { continue 1; }
break;
}
$l10 = __add64($l2, $l10);
$l10 = (__ltu64($l10, $l1)) ? $l10 : $l1;
$l4 = (__ltu64($l4, $l10)) ? $l10 : $l4;
continue 2;
} while (false);
break;
}
$l2 = __add64($l2, 1);
continue 1;
}
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(1417849040, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
