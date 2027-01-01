<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F668 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
if ((($l3 > 15))) { goto B8; }
if (((((F656::run($l0, $l2)) & 1) === 0))) { goto B8; }
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = $l1 + (0.02);
$l7 = (namespace\__loadI64($l0 + 40));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l7 === 0))) === 0))) { goto B21; }
$s0 = 0;
return $s0;
B21:
$t5 = namespace\__loadI64($l2 + 264);
$l8 = ((namespace\__loadI32($l0 + 32)) + $l3) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l8 + 84) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B27; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l2 + 256)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B35; }
if ((((namespace\__loadI328U($l0 + 102)) !== 5))) { goto B40; }
$t14 = namespace\__loadF64((($l8 + 8) & 0xFFFFFFFF));
$t15 = namespace\__loadF64((($l8 + 24) & 0xFFFFFFFF));
if (((((int)((($t14 + $t15) > $l6))) === 0))) { goto B40; }
$l4 = 1;
goto B8;
B40:
$l4 = 1;
if (((F668::run($l8, $l1, $l2, $l5)) & 1)) { goto B8; }
B35:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
B27:
break;
}
namespace\f48(1978034899, 17);
namespace\__trap();
B8:
return $l4;
}
}
