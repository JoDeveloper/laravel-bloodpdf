<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2058 {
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
do {
do {
$t0 = ($l1 > 32);
if ($t0) { break 1; }
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l4 !== $l3);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l5 = __add64($l4, 1);
$t3 = __loadI32($l0);
$l1 = ($t3 + (((($l4 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l1 + 104) & 0xFFFFFFFF;
$t4 = __loadI64($l6);
$l7 = $t4;
$l4 = 0;
$l8 = ($l1 + 96) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = ($l4 !== $l7);
if ($t5) { break 1; }
$l4 = $l5;
continue 3;
} while (false);
do {
do {
$t6 = __loadI64($l6);
$t7 = !__ltu64($l4, $t6);
if ($t7) { break 1; }
$l9 = __add64($l4, 1);
do {
do {
$t8 = __loadI32($l8);
$l10 = ($t8 + (__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t9 = __loadI328U($l10);
$l1 = $t9;
$t10 = ($l1 + 4294967274) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 1; } elseif ($t10 === 3) { break 7; } else { break 2; }
} while (false);
$t11 = __loadI64($l10 + 16);
$l4 = __add64($t11, 1);
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
$t12 = ($l4 === 0);
if ($t12) { break 4; }
$l11 = 1;
$t13 = __loadI32($l10 + 8);
$t14 = F2058::run(($t13 + $l1) & 0xFFFFFFFF, $l2);
$t15 = $t14 & 1;
if ($t15) { break 8; }
continue 1;
}
} while (false);
$l4 = $l9;
$t16 = ((($l1 + 4294967290) & 0xFFFFFFFF) >= 2);
if ($t16) { continue 3; }
$t17 = __loadI64($l10 + 24);
$l4 = __add64($t17, 1);
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
$t18 = ($l4 === 0);
if ($t18) { break 3; }
$l11 = 1;
$t19 = __loadI32($l10 + 16);
$t20 = F2058::run(($t19 + $l1) & 0xFFFFFFFF, $l2);
$t21 = $t20 & 1;
if ($t21) { break 7; }
continue 1;
}
} while (false);
F48::run(1040800566, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l9;
continue 1;
}
break;
}
} while (false);
$l11 = 1;
} while (false);
return $l11;
}
}
