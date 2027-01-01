<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F786 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = (namespace\__loadI64($l2 + 136));
$l5 = (namespace\__loadI32($l0 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
$l6 = 0.0;
if (((namespace\__loadI328U($l0 + 102)))) { goto B26; }
$l7 = (namespace\__loadI64($l1 + 264));
$l8 = (namespace\__loadI32($l0 + 84));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B16; }
$l9 = (namespace\__loadI32($l2 + 128));
$l5 = ($l9 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadF64($l5 + 80));
$l11 = (namespace\__loadF64($l5 + 48));
$l12 = (namespace\__loadI32($l1 + 256));
if (((F623::run(($l12 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1)) { goto B26; }
if ((($l3 > 255))) { goto B26; }
if (((($l11 + $l10) > (0.0)))) { goto B26; }
$l13 = (namespace\__loadI64($l0 + 40));
$l14 = 0;
$l15 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ((namespace\__mul32((($l15 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = $l15;
if ((($l13 === $l17))) { goto B60; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 32)) + $l5) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B15; }
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
if (((F785::run($l8, $l1)) & 1)) { continue 1; }
break;
}
$l5 = (namespace\__loadI328U((((($l12 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF)));
$l16 = ($l5) ? $l16 : $l17;
$l14 = ($l5) ? $l14 : 1;
continue 1;
B60:
break;
}
$l6 = 0.0;
if (((($l14 & 255) === 0))) { goto B26; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B25; }
$l5 = ((namespace\__loadI32($l0 + 32)) + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 102)) === 3))) { goto B26; }
$l8 = (namespace\__loadI32($l5 + 88));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$t31 = namespace\__loadF64($l0 + 8);
$t32 = namespace\__loadF64($l0 + 24);
$t33 = namespace\__loadF64($l5 + 8);
$t34 = namespace\__loadF64($l5 + 24);
$l6 = (($t31 + $t32) - $t33) - $t34;
$l10 = (namespace\__loadF64((((($l9 + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if ((($l6 < $l10))) { goto B100; }
if ((($l10 != $l10))) { goto B100; }
if ((($l6 == $l10))) { goto B112; }
$l6 = $l10;
goto B100;
B112:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
B100:
$l10 = 0.0;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B121; }
$l10 = $l6;
if ((($l6 != (0.0)))) { goto B121; }
$l10 = 0.0;
B121:
$t41 = F786::run($l5, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF);
$l6 = $l10 + $t41;
B26:
$s0 = $l6;
return $s0;
B25:
namespace\f48(1493719027, 79);
namespace\__trap();
B17:
namespace\f48(1493719027, 1);
namespace\__trap();
B16:
namespace\f48(1493719027, 16);
namespace\__trap();
B15:
namespace\f48(1493719027, 47);
namespace\__trap();
B14:
namespace\f48(1493719027, 113);
namespace\__trap();
}
}
