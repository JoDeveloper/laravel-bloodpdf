<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F590 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = __loadI32($l0 + 84);
$l4 = $t0;
$t1 = !__ltu64($l4, $l2);
if ($t1) { break 1; }
$l5 = 7;
$t2 = __loadI328U((((($l1 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l4 = $t2;
$t3 = ($l4 === 7);
if ($t3) { break 3; }
$t4 = __loadI328U($l0 + 102);
$l5 = $t4;
$t5 = ($l5 === 3);
if ($t5) { break 2; }
$t6 = ($l3 > 31);
if ($t6) { break 2; }
$t7 = __loadI64($l0 + 40);
$l6 = $t7;
$t8 = ($l6 === 0);
if ($t8) { break 2; }
$t9 = $l5;
if ($t9) { break 2; }
$t10 = __loadI32($l0 + 32);
$l0 = ($t10 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t11 = __loadI328U((($l0 + 4294967294) & 0xFFFFFFFF));
$t12 = ($t11 === 3);
if ($t12) { break 2; }
$l5 = 7;
$t13 = F590::run(($l0 + 4294967192) & 0xFFFFFFFF, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF);
$t14 = (($t13 & 255) !== 7);
if ($t14) { break 2; }
break 3;
} while (false);
F48::run(1800271632, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l4;
} while (false);
return $l5;
}
}
