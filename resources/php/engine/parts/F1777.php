<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1777 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((($l2 >= 49))) { goto B7; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = namespace\__loadI64($l0 + 40);
$l4 = (\is_int($v64 = $t1 + 1) ? $v64 : namespace\__add64($t1, 1));
$l2 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((((int)(($l4 === 0))) === 0))) { goto B16; }
$s0 = 0;
return $s0;
B16:
$t3 = namespace\__loadI64($l1 + 264);
$l5 = (namespace\__loadI32($l0 + 32));
$l6 = (namespace\__loadI32((($l5 + $l2) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B23; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3044) & 0xFFFFFFFF))))) { goto B7; }
B23:
$l6 = 1;
$l2 = ($l2 + 104) & 0xFFFFFFFF;
if (((F1777::run(((($l5 + $l2) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF, $l1, $l3)) & 1)) { goto B6; }
continue 1;
}
B7:
$l6 = 1;
B6:
return $l6;
}
}
