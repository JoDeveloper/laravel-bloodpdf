<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F778 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$t0 = namespace\__loadI64($l1 + 264);
$l2 = (namespace\__loadI32($l0 + 84));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3071) & 0xFFFFFFFF))))) { goto B17; }
$s0 = 0;
return $s0;
B17:
$l3 = (namespace\__loadI64($l0 + 40));
$l4 = INF;
$l5 = 0.0;
$l6 = 0;
$l7 = INF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l6))) { goto B34; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l8 = (namespace\__loadI32($l0 + 32));
$l9 = ($l8 + $l2) & 0xFFFFFFFF;
$l10 = ($l2 + 104) & 0xFFFFFFFF;
$l2 = $l10;
if (((F779::run((namespace\__loadI32($l9)), $l1)) & 1)) { continue 1; }
break;
}
$l2 = ((($l8 + $l10) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$l11 = (namespace\__loadF64($l2 + 8));
if (((((int)(($l11 < $l4))) === 0))) { goto B51; }
$t14 = namespace\__loadF64($l2 + 24);
$l7 = $l11 + $t14;
$l4 = $l11;
B51:
if ((($l5 > $l11))) { continue 1; }
if ((($l11 != $l11))) { continue 1; }
$l5 = (($l5 == $l11)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l11;
continue 1;
B34:
break;
}
$s0 = (int)(($l5 >= ($l7 + (-1.0))));
return $s0;
B11:
namespace\f48(698144308, 3);
namespace\__trap();
}
}
