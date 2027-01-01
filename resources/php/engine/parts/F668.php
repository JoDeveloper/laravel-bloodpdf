<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F668 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0.0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = 0.0;
$l4 = (namespace\__loadF64($l0 + 24));
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B11; }
$l3 = $l4;
if ((($l4 != (0.0)))) { goto B11; }
$l3 = 0.0;
B11:
$t3 = namespace\__loadF64($l0 + 8);
$l3 = $l3 + $t3;
if ((($l2 > 15))) { goto B24; }
$l5 = (namespace\__loadI328U($l0 + 102));
if ((($l5 > 6))) { goto B27; }
if ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 74)) { goto B24; }
B27:
$l6 = (namespace\__loadI64($l1 + 264));
$l5 = (namespace\__loadI32($l0 + 84));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B24; }
$l7 = (namespace\__loadI32($l1 + 256));
if (((namespace\__loadI328U((((($l7 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3038) & 0xFFFFFFFF))))) { goto B24; }
$l8 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l0 + 40));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ((namespace\__mul32((($l10 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l10))) { goto B24; }
$l11 = (namespace\__loadI32($l0 + 32));
$l5 = (namespace\__loadI32((($l11 + $l2) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B23; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((((($l7 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
break;
}
$l4 = (F668::run(((($l11 + $l2) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF, $l1, $l8));
if ((($l3 > $l4))) { continue 1; }
if ((($l4 != $l4))) { continue 1; }
$l3 = (($l3 == $l4)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l4;
continue 1;
}
B24:
$s0 = $l3;
return $s0;
B23:
namespace\f48(1596254089, 60);
namespace\__trap();
}
}
