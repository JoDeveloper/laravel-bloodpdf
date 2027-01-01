<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F562 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = (namespace\__loadI64($l1 + 264));
$l4 = (namespace\__loadI32($l0 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B8; }
$l5 = (namespace\__loadI32($l1 + 256));
$l6 = (namespace\__loadI328U((((($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF)));
if ((($l2 > 31))) { goto B20; }
$l7 = (namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF)));
if ((($l7 === 0))) { goto B20; }
if (((namespace\__loadI3216U($l0 + 100)))) { goto B20; }
$l4 = (namespace\__loadI328U($l0 + 102));
if (((F580::run($l4)) & 1)) { goto B20; }
if (((((($l4 + 4294967292) & 0xFFFFFFFF) & 255) <= 2))) { goto B20; }
$l8 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = namespace\__mul32((($l9 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l9))) { goto B20; }
$l10 = ((namespace\__loadI32($l0 + 32)) + $l2) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l10 + 84) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
$l4 = ($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l4 + 3036)) & 6) === 2))) { goto B53; }
if ((((namespace\__loadI328U($l4 + 3087)) === 0))) { goto B52; }
B53:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
B52:
break;
}
$t23 = ((namespace\__loadI328U($l10 + 102)) + 4294967295) & 0xFFFFFFFF;
if ($t23 === 0) { goto B20; } elseif ($t23 === 1) { goto B68; } elseif ($t23 === 2) { goto B20; } else { goto B68; }
B68:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$t24 = F562::run($l10, $l1, $l8);
$l6 = (F814::run($l6, $t24 & 255)) & 255;
if (((F1931::run($l10, $l1, 0)) & 1)) { continue 1; }
break;
}
B20:
$s0 = $l6;
return $s0;
B19:
namespace\f48(1873930842, 57);
namespace\__trap();
B8:
namespace\f48(1873930842, 1);
namespace\__trap();
}
}
