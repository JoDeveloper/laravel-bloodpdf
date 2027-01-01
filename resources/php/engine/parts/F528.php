<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F528 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 < 32))) { goto B17; }
$l5 = -1.0E+18;
$l6 = 1.0E+18;
goto B16;
B17:
$l7 = (namespace\__loadI328U($l1 + 102));
if ((($l7 !== 3))) { goto B24; }
$t3 = namespace\__loadI32($l2 + 3080);
$l8 = (namespace\__loadI64($l2 + 3088));
F410::run(($l4 + 16) & 0xFFFFFFFF, $l1, ($l2 + 2000) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $t3, $l8);
$l6 = (namespace\__loadF64($l4 + 16));
$t6 = namespace\__loadF64($l4 + 32);
$l5 = $l6 + $t6;
goto B16;
B24:
$t7 = namespace\__loadI64($l2 + 2136);
$l9 = (namespace\__loadI32($l1 + 88));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B40; }
$l6 = 1.0E+18;
$l5 = -1.0E+18;
if ((($l3 === 0))) { goto B48; }
$l10 = (namespace\__loadI32($l2 + 2128));
if ((($l7 > 13))) { goto B54; }
if ((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 12352)) { goto B53; }
B54:
$l7 = ($l10 + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t14 = namespace\__loadF64((($l7 + 64) & 0xFFFFFFFF));
$t15 = namespace\__loadF64((($l7 + 72) & 0xFFFFFFFF));
$t16 = namespace\__loadF64((($l7 + 80) & 0xFFFFFFFF));
$t17 = namespace\__loadF64((($l7 + 88) & 0xFFFFFFFF));
if (((((($t14 + $t15) + $t16) + $t17) > (0.0)))) { goto B53; }
$t19 = namespace\__loadI64($l2 + 264);
$l7 = (namespace\__loadI32($l1 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B39; }
if (((((F493::run(((namespace\__loadI32($l2 + 256)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B48; }
B53:
$l6 = (namespace\__loadF64($l1));
$t26 = namespace\__loadF64($l1 + 16);
$l5 = $l6 + $t26;
B48:
$l8 = 0;
$l11 = (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF)));
if ((($l11 !== 0))) { goto B83; }
$l7 = ($l2 + 1752) & 0xFFFFFFFF;
$t29 = namespace\__loadI6416U($l1 + 100);
$l12 = (namespace\__loadI6432U($l1 + 96));
$l13 = (\is_int($v64 = $t29 + $l12) ? $v64 : namespace\__add64($t29, $l12));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l12))) { goto B83; }
$l14 = (F516::run($l7, $l12));
if ((($l6 < $l14))) { goto B97; }
if ((($l14 != $l14))) { goto B97; }
if ((($l6 == $l14))) { goto B104; }
$l6 = $l14;
goto B97;
B104:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
B97:
$l14 = (F516::run($l7, $l12));
$l15 = (F131::run($l7, $l12));
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l14 = $l14 + $l15;
if ((($l5 > $l14))) { continue 1; }
if ((($l14 != $l14))) { continue 1; }
$l5 = (($l5 == $l14)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l14;
continue 1;
}
B83:
$l3 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B16; }
$t41 = namespace\__loadI32($l1 + 32);
F528::run($l4, ($t41 + $l7) & 0xFFFFFFFF, $l2, $l3);
$l14 = (namespace\__loadF64($l4));
if ((($l6 < $l14))) { goto B136; }
if ((($l14 != $l14))) { goto B136; }
if ((($l6 == $l14))) { goto B143; }
$l6 = $l14;
goto B136;
B143:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
B136:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l4 + 8));
if ((($l5 > $l14))) { continue 1; }
if ((($l14 != $l14))) { continue 1; }
break;
}
$l5 = (($l5 == $l14)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l14;
continue 1;
}
B40:
namespace\f48(780492486, 38);
namespace\__trap();
B39:
namespace\f48(780492486, 81);
namespace\__trap();
B16:
namespace\__storeF64($l0, $l6);
namespace\__storeF64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
