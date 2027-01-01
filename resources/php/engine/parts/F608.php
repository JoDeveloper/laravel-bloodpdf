<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F608 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = $l4 + (0.02);
$l7 = 0;
$l8 = $l5 & 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l3 !== $l7);
if ($t0) { break 1; }
$l7 = $l3;
break 4;
} while (false);
do {
$t1 = __loadI64($l2);
$l9 = $t1;
$t2 = !__ltu64($l9, $l1);
if ($t2) { break 1; }
do {
$l5 = ($l0 + (__mul32((($l9 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t3 = __loadI328U($l5);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
do {
$t5 = ($l8 === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l6 + 264);
$t7 = __loadI32($l5 + 92);
$l10 = $t7;
$t8 = !__ltu64($l10, $t6);
if ($t8) { break 5; }
$t9 = __loadI32($l6 + 256);
$t10 = __loadI328U((((($t9 + (__mul32($l10, 3128))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF));
$t11 = ($t10 !== 2);
if ($t11) { break 2; }
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t12 = F610::run($l5, $l6);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = F611::run($l5, $l6, 0);
$t15 = ($t14 > $l4);
if ($t15) { break 5; }
} while (false);
$l7 = __add64($l7, 1);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(763408427, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(763408427, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return (int)(__ltu64($l7, $l3));
}
}
