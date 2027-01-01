<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F515 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((($l3 >= 256))) { goto B6; }
if ((((namespace\__loadI328U($l0 + 102)) !== 1))) { goto B10; }
$t3 = namespace\__loadF64($l0);
$t4 = namespace\__loadF64($l0 + 16);
if (((((int)((($t3 + $t4) >= $l2))) === 0))) { goto B10; }
$t6 = namespace\__loadI64($l1 + 2136);
$l4 = (namespace\__loadI32($l0 + 88));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B9; }
$l5 = 1;
$l4 = ((namespace\__loadI32($l1 + 2128)) + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadF64($l4 + 72)) > (0.0)))) { goto B5; }
if ((((namespace\__loadF64($l4 + 40)) > (0.0)))) { goto B5; }
B10:
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t14 = namespace\__loadI64($l0 + 40);
$l6 = (\is_int($v64 = $t14 + 1) ? $v64 : namespace\__add64($t14, 1));
$l3 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B6; }
$l5 = 1;
$t16 = namespace\__loadI32($l0 + 32);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
if (((F515::run(($t16 + $l3) & 0xFFFFFFFF, $l1, $l2, $l4)) & 1)) { goto B5; }
continue 1;
}
B9:
namespace\f48(1020181338, 24);
namespace\__trap();
B6:
$l5 = 0;
B5:
return $l5;
}
}
