<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F618 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l4 = $t1;
$t2 = !__ltu64($l4, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 256);
$l1 = ($t3 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$l5 = 2294967296;
do {
$t4 = __loadI32((($l0 + 92) & 0xFFFFFFFF));
$l0 = $t4;
$t5 = ($l0 === 4294967295);
if ($t5) { break 1; }
$t6 = !__ltu64($l0, $l3);
if ($t6) { break 1; }
$t7 = __loadI32((((($l2 + (__mul32($l0, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l5 = $t7;
} while (false);
do {
do {
$t8 = __loadI328U((($l1 + 3036) & 0xFFFFFFFF));
$l4 = $t8;
$t9 = ($l4 > 4);
if ($t9) { break 1; }
$l0 = 1;
$t10 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 22;
if ($t10) { break 2; }
} while (false);
$l0 = 1;
$t11 = F1630::run($l1, $l5);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$t13 = __loadI328U($l1 + 3038);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = __loadI328U($l1 + 3039);
$t16 = $t15;
if ($t16) { break 1; }
$t17 = __loadI328U($l1 + 3040);
$l0 = (int)(($t17 !== 0));
} while (false);
$s0 = $l0;
return $s0;
} while (false);
F48::run(262239600, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
