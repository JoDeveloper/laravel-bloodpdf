<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F584 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$t0 = namespace\__loadI64($l1 + 264);
$l3 = (namespace\__loadI32($l0 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l4 = 0;
$l1 = ((namespace\__loadI32($l1 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 3084)) === 2))) { goto B18; }
if (((F168::run($l1)) & 1)) { goto B18; }
if ((((namespace\__loadI64((($l1 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B18; }
if (((F546::run($l1)) & 1)) { goto B18; }
if (((namespace\__loadI328U($l1 + 3038)))) { goto B18; }
if ((((namespace\__loadF64($l1 + 2792)) < (0.999)))) { goto B18; }
$l3 = (namespace\__loadI328U($l0 + 102));
if ((($l3 !== 6))) { goto B39; }
$l5 = (namespace\__loadI64($l0 + 40));
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l6))) { goto B51; }
$l4 = (namespace\__loadI32($l0 + 32));
$l3 = ($l4 + $l1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t22 = ((namespace\__loadI328U($l3)) + 4294967288) & 0xFFFFFFFF;
if ($t22 === 0) { goto B63; } elseif ($t22 === 1) { continue 1; } elseif ($t22 === 2) { goto B53; } else { continue 1; }
B63:
break;
}
$t23 = namespace\__loadI64((((($l4 + $l1) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 40);
$l8 = (\is_int($v64 = $l7 + $t23) ? $v64 : namespace\__add64($l7, $t23));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B52; }
namespace\f45(719622922, 55);
namespace\__trap();
B53:
$l8 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l8 === 0))) { goto B10; }
B52:
$l7 = $l8;
continue 1;
B51:
break;
}
$s0 = (int)(((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)));
return $s0;
B39:
$l9 = (F580::run($l3));
if (($l3)) { goto B18; }
if (($l9 & 1)) { goto B18; }
$l6 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((!((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B95; }
$s0 = 1;
return $s0;
B95:
if ((($l6 !== 0))) { goto B18; }
$l4 = 1;
if ((((namespace\__loadI3216U($l0 + 100)) === 0))) { goto B18; }
if ((((namespace\__loadI328U($l1 + 3050)) !== 1))) { goto B110; }
$t36 = namespace\__loadF64($l1 + 2808);
$t37 = namespace\__loadF64($l1 + 2816);
$l10 = $t36 * $t37;
goto B109;
B110:
$l10 = (namespace\__loadF64($l1 + 2816));
B109:
$t39 = namespace\__loadI64($l2 + 136);
$l1 = (namespace\__loadI32($l0 + 88));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN)))) { goto B9; }
$t42 = namespace\__loadF64($l0 + 24);
$l1 = ((namespace\__loadI32($l2 + 128)) + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t44 = namespace\__loadF64($l1 + 48);
$t45 = namespace\__loadF64($l1 + 80);
$t46 = namespace\__loadF64($l1 + 32);
$t47 = namespace\__loadF64($l1 + 64);
$l4 = (int)(($t42 > (($t44 + ($t45 + ($l10 + ($t46 + $t47)))) + (0.5))));
B18:
$s0 = $l4;
return $s0;
B11:
namespace\f48(719622922, 1);
namespace\__trap();
B10:
namespace\f45(719622922, 67);
namespace\__trap();
B9:
namespace\f48(719622922, 122);
namespace\__trap();
}
}
