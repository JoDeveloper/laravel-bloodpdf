<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F827 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 2280));
$l5 = (namespace\__loadI32($l1 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B23; }
$t3 = namespace\__loadI64($l0 + 1568);
$l6 = (namespace\__loadI32($l1 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B22; }
$l7 = (namespace\__loadI32($l0 + 2272));
$l5 = ($l7 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = namespace\__loadF64($l5 + 48);
$t8 = namespace\__loadF64($l5 + 80);
$l8 = $t7 + $t8;
$t9 = namespace\__loadF64($l5 + 32);
$t10 = namespace\__loadF64($l5 + 64);
$l9 = $t9 + $t10;
$l10 = (namespace\__loadF64($l1 + 8));
$l11 = $l9 + $l10;
$l12 = ((namespace\__loadI32($l0 + 1560)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI328U((($l12 + 3058) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI64($l1 + 40));
if ((($l13 === 0))) { goto B51; }
$l2 = (namespace\__loadI32($l1 + 32));
if (((($l6 & 255) === 1))) { goto B20; }
$l5 = (namespace\__loadI32($l2 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B21; }
$t20 = namespace\__loadF64($l2 + 8);
$t21 = namespace\__loadF64((($l7 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = ($t20 - $t21) - $l11;
if (((((int)(($l14 > (0.01)))) === 0))) { goto B20; }
if ((((namespace\__loadI64($l1 + 48)) === 0))) { goto B70; }
$l15 = $l13;
goto B69;
B70:
namespace\__store24($l3 + 72, 0, $l13, $l2);
namespace\f474(($l3 + 72) & 0xFFFFFFFF, $l13, $l13, 3358143105);
$l2 = (namespace\__loadI32($l3 + 72));
$l15 = (namespace\__loadI64($l3 + 80));
namespace\__store24($l1 + 32, (namespace\__loadI64($l3 + 88)), $l15, $l2);
B69:
$l7 = ($l0 + 2616) & 0xFFFFFFFF;
$l6 = ($l0 + 1896) & 0xFFFFFFFF;
$l14 = -$l14;
$l5 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B96; }
F556::run($l5, 0.0, $l14, $l6, $l7);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
B96:
$l13 = (namespace\__loadI6416U($l1 + 100));
$l4 = (namespace\__loadI6432U($l1 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B111; }
F627::run($l6, $l4, 0.0, $l14);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B111:
$l7 = (namespace\__loadI32($l0 + 2272));
$l4 = (namespace\__loadI64($l0 + 2280));
goto B19;
B51:
$l13 = (namespace\__loadI6416U($l1 + 100));
if ((($l13 === 0))) { goto B129; }
$l5 = ($l0 + 1896) & 0xFFFFFFFF;
$l4 = (namespace\__loadI6432U($l1 + 96));
F1158::run(($l3 + 40) & 0xFFFFFFFF, $l5, $l4);
$t37 = namespace\__loadI3216U($l3 + 70);
F141::run(($l3 + 20) & 0xFFFFFFFF, $l5, $t37);
$l16 = (namespace\__loadF32($l3 + 20));
$l0 = (namespace\__loadI3216U($l3 + 28));
$l10 = (F1174::run($l2, $l0, $l12));
if (((($l6 & 255) === 1))) { goto B128; }
$l17 = $l16;
$l14 = (F116::run($l2, $l0, $l17));
$t43 = F117::run($l2, $l0, $l17);
$l17 = -$t43;
$l6 = 0;
if ((($l0 < 14))) { goto B154; }
$t45 = namespace\__loadI64($l2 + 32);
$l6 = (int)(namespace\__ltu64(((($l0 + 4294967282) & 0xFFFFFFFF)), $t45));
B154:
F140::run($l3, $l6, $l10, $l14, $l17);
$t46 = namespace\__loadF64($l3 + 40);
$t47 = namespace\__loadF64($l3);
$l14 = $t46 - (($l11 + $l14) + $t47);
if (((((int)(($l14 > (0.01)))) === 0))) { goto B128; }
$l14 = -$l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B128; }
F627::run($l5, $l4, 0.0, $l14);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B129:
$l11 = (namespace\__loadF64($l1 + 24));
$l14 = $l9 + $l8;
if ((($l11 < $l14))) { goto B177; }
if ((($l14 != $l14))) { goto B177; }
if ((($l11 == $l14))) { goto B185; }
$l11 = $l14;
goto B177;
B185:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
B177:
namespace\__storeF64($l1 + 24, $l11);
goto B18;
B128:
$l11 = (namespace\__loadF64($l1 + 24));
$l14 = $l8 + ($l9 + $l10);
if ((($l11 < $l14))) { goto B196; }
if ((($l14 != $l14))) { goto B196; }
if ((($l11 == $l14))) { goto B204; }
$l11 = $l14;
goto B196;
B204:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
B196:
namespace\__storeF64($l1 + 24, $l11);
goto B18;
B23:
namespace\f48(1679071552, 1);
namespace\__trap();
B22:
namespace\f48(1679071552, 31);
namespace\__trap();
B21:
namespace\f48(1679071552, 50);
namespace\__trap();
B20:
$l15 = $l13;
B19:
$l2 = ($l2 + 88) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l2 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l13))) { goto B231; }
$l6 = (namespace\__loadI32($l5));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
$l14 = (namespace\__loadF64((((($l7 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B241; }
if ((($l14 != (0.0)))) { goto B240; }
B241:
$l14 = 0.0;
B240:
$l6 = ($l5 + 4294967232) & 0xFFFFFFFF;
$l0 = ($l5 + 4294967216) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$t64 = namespace\__loadF64($l0);
$t65 = namespace\__loadF64($l6);
$l14 = $l14 + ($t64 + $t65);
if ((($l11 > $l14))) { continue 1; }
if ((($l14 != $l14))) { continue 1; }
break;
}
$l11 = (($l11 == $l14)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1]) : $l14;
continue 1;
B231:
break;
}
$l9 = (namespace\__loadF64($l1 + 24));
$l14 = $l8 + ($l11 - $l10);
if ((($l9 < $l14))) { goto B269; }
if ((($l14 != $l14))) { goto B269; }
if ((($l9 == $l14))) { goto B277; }
$l9 = $l14;
goto B269;
B277:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B269:
namespace\__storeF64($l1 + 24, $l9);
B18:
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
return;
B17:
namespace\f48(1679071552, 121);
namespace\__trap();
}
}
