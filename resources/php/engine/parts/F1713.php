<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1713 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l1 + 3160);
$l5 = (namespace\__loadI32($l2 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B24; }
$l5 = ((namespace\__loadI32($l1 + 3152)) + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadF64($l5 + 80));
$l7 = (namespace\__loadF64($l5 + 64));
$l8 = (namespace\__loadF64($l5 + 48));
$l9 = (namespace\__loadF64($l5 + 32));
$t8 = namespace\__loadI32($l1 + 4352);
$l10 = (namespace\__loadI64($l1 + 4360));
F446::run(($l4 + 512) & 0xFFFFFFFF, $l2, ($l1 + 3024) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $t8, $l10);
$l11 = (namespace\__loadI32($l2 + 32));
namespace\__storeI64($l2 + 32, 0);
$l12 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 40, 0);
$l13 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 48, 0);
namespace\__storeI64($l4 + 488, 0);
namespace\__storeI64($l4 + 496, 0);
namespace\__storeI64($l4 + 504, 0);
namespace\__storeI64($l4 + 464, 0);
namespace\__storeI64($l4 + 472, 0);
namespace\__storeI64($l4 + 480, 0);
$l14 = (namespace\__loadF64($l2 + 8));
$l15 = ($l3 + $l14) + (0.5);
$l16 = (namespace\__loadI3216U($l2 + 104));
$l17 = (namespace\__loadI32($l2 + 100));
$l10 = $l12;
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B68; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, $l5, 112);
if ((($l13 !== 0))) { goto B74; }
F424::run(($l4 + 352) & 0xFFFFFFFF);
B74:
$l18 = ($l4 + 464) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l4 + 472)) !== 0))) { goto B80; }
$t20 = namespace\__loadF64($l4 + 360);
$t21 = namespace\__loadF64($l4 + 376);
if (((((int)((($t20 + $t21) <= $l15))) === 0))) { goto B80; }
$l18 = ($l4 + 488) & 0xFFFFFFFF;
B80:
namespace\f145($l18, ($l4 + 352) & 0xFFFFFFFF);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B68:
$l10 = (namespace\__loadI64(0 + 1299352));
$l19 = $l10 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1)))) | ($l10 & -4294967296));
namespace\f150($l11, ($l11) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
namespace\__storeI6432(0 + 1299352, $l10);
$l9 = $l9 + $l7;
$l10 = (namespace\__loadI64($l4 + 496));
if ((($l10 === 0))) { goto B22; }
$l7 = (namespace\__loadF64($l2 + 24));
$l5 = ((namespace\__loadI32($l4 + 488)) + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t28 = namespace\__loadF64((($l5 + 4294967192) & 0xFFFFFFFF));
$t29 = namespace\__loadF64((($l5 + 4294967208) & 0xFFFFFFFF));
$l15 = ($t28 + $t29) - $l14;
if ((($l3 > $l15))) { goto B109; }
if ((($l15 != $l15))) { goto B109; }
if ((($l3 == $l15))) { goto B119; }
$l3 = $l15;
goto B109;
B119:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B109:
if ((($l7 < $l3))) { goto B23; }
if ((($l3 != $l3))) { goto B23; }
if ((($l7 != $l3))) { goto B22; }
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
goto B22;
B24:
namespace\f48(1906615346, 1);
namespace\__trap();
B23:
$l3 = $l7;
B22:
namespace\__storeF64($l4 + 328, $l14);
$l20 = (namespace\__loadF64($l2 + 16));
namespace\__storeF64($l4 + 336, $l20);
$l21 = (namespace\__loadF64($l2));
namespace\__storeF64($l4 + 320, $l21);
namespace\__storeF64($l4 + 344, $l3);
$l7 = 0.0;
$l15 = 0.0;
$l9 = $l3 - $l9;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B151; }
$l15 = $l9;
if ((($l9 != (0.0)))) { goto B151; }
$l15 = 0.0;
B151:
namespace\__storeF64($l4 + 312, $l15);
$l9 = (namespace\__loadF64($l4 + 528));
namespace\__storeF64($l4 + 304, $l9);
namespace\__storeF64($l4 + 296, (namespace\__loadF64($l4 + 520)));
$l22 = (namespace\__loadF64($l4 + 512));
namespace\__storeF64($l4 + 288, $l22);
F1715::run(($l4 + 176) & 0xFFFFFFFF, $l1, $l2, ($l4 + 320) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF, 1, 0, ($l4 + 488) & 0xFFFFFFFF);
namespace\__storeI3216($l4 + 280, $l16);
namespace\__storeI32($l4 + 276, $l17);
$l15 = (namespace\__loadF64($l2 + 24)) - $l3;
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B172; }
$l7 = $l15;
if ((($l15 != (0.0)))) { goto B172; }
$l7 = 0.0;
B172:
$l6 = $l8 + $l6;
$l13 = (namespace\__loadI64($l4 + 472));
if ((($l13 === 0))) { goto B183; }
$l18 = (namespace\__loadI32($l4 + 464));
$t49 = namespace\__loadF64($l18 + 8);
$l8 = $l14 - $t49;
$l15 = -$l3;
if ((($l8 < $l15))) { goto B188; }
if ((($l8 != $l8))) { goto B188; }
if ((($l8 == $l15))) { goto B198; }
$l15 = $l8;
goto B188;
B198:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
B188:
$l10 = $l13;
$l5 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B208; }
F580::run($l1, $l5, 0.0, $l15);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B208:
$l5 = ($l18 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t54 = namespace\__loadF64((($l5 + 4294967192) & 0xFFFFFFFF));
$t55 = namespace\__loadF64((($l5 + 4294967208) & 0xFFFFFFFF));
$l15 = $l6 + (($t54 + $t55) - $l14);
if ((($l7 > $l15))) { goto B183; }
if ((($l15 != $l15))) { goto B183; }
if ((($l7 == $l15))) { goto B227; }
$l7 = $l15;
goto B183;
B227:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
B183:
namespace\__storeF64($l4 + 160, $l20);
namespace\__storeF64($l4 + 152, $l14);
namespace\__storeF64($l4 + 144, $l21);
namespace\__storeF64($l4 + 168, $l7);
$l15 = 0.0;
$l3 = $l7 - $l6;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B240; }
$l15 = $l3;
if ((($l3 != (0.0)))) { goto B240; }
$l15 = 0.0;
B240:
namespace\__storeF64($l4 + 136, $l15);
namespace\__storeF64($l4 + 128, $l9);
namespace\__storeF64($l4 + 120, $l14);
namespace\__storeF64($l4 + 112, $l22);
F1715::run($l4, $l1, $l2, ($l4 + 144) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, 0, 1, ($l4 + 464) & 0xFFFFFFFF);
$t61 = namespace\__loadI32($l2 + 32);
$t62 = namespace\__loadI64($l2 + 40);
$t63 = namespace\__loadI64($l2 + 48);
namespace\f442($t61, $t62, $t63);
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 176) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, ($l0 + 112) & 0xFFFFFFFF, $l4, 112);
$__bloodpdfEngineG0 = ($l4 + 544) & 0xFFFFFFFF;
}
}
