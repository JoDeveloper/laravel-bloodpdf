<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1062 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l4 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 144) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l4 + 160)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l4 + 152)));
namespace\__storeI64($l4 + 472, (namespace\__loadI64($l4 + 144)));
F884::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 464, $l5);
namespace\__storeI64($l4 + 456, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l4 + 448, (namespace\__loadI64($l4 + 120)));
$l1 = (namespace\f343(($l4 + 448) & 0xFFFFFFFF, 1236448));
if ((($l5 < 1))) { goto B41; }
namespace\f64(($l4 + 448) & 0xFFFFFFFF);
B41:
$l6 = $l1 & 1;
if ((($l6 === 0))) { goto B48; }
F1051::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF, 1236448);
if ((((namespace\__loadI64($l4 + 488)) >= 1))) { goto B47; }
goto B46;
B48:
F1051::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF, 1236400);
if ((((namespace\__loadI64($l4 + 488)) < 1))) { goto B46; }
B47:
namespace\f64(($l4 + 472) & 0xFFFFFFFF);
B46:
$l1 = 0;
if ((((namespace\__loadI328U($l4 + 416)) === 0))) { goto B66; }
namespace\__storeI64($l4 + 408, (namespace\__loadI64($l4 + 440)));
namespace\__storeI64($l4 + 400, (namespace\__loadI64($l4 + 432)));
namespace\__storeI64($l4 + 392, (namespace\__loadI64($l4 + 424)));
F1024::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l4 + 408)) < 1))) { goto B77; }
namespace\f64(($l4 + 392) & 0xFFFFFFFF);
B77:
$l7 = (namespace\__loadI32($l4 + 368));
$l8 = (namespace\__loadI64($l4 + 376));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B85; }
$t23 = namespace\__loadI64($l4 + 384);
namespace\f346($l7, $l8, $t23);
goto B66;
B85:
namespace\f931(($l4 + 168) & 0xFFFFFFFF, $l7);
$l9 = 0.0;
$l10 = 0.5;
$l5 = 0;
$l11 = (namespace\__loadI64($l4 + 184));
$l12 = (namespace\__loadI32($l4 + 168));
$l13 = (namespace\__loadI64($l4 + 176));
if ((($l13 === 0))) { goto B103; }
if (((((F1098::run($l12, $l2)) & 255) === 1))) { goto B103; }
F884::run(($l4 + 96) & 0xFFFFFFFF, $l12);
$l14 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 360, $l14);
$l15 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 352, $l15);
namespace\__storeI32($l4 + 348, (namespace\__loadI32($l4 + 100)));
$l16 = (namespace\__loadI32($l4 + 96));
namespace\__storeI32($l4 + 344, $l16);
$l1 = 0;
$l15 = namespace\__add64(((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l15), -2);
if ((((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B125; }
$t35 = ($l15 & 0xFFFFFFFF);
if ($t35 === 0) { goto B131; } elseif ($t35 === 1) { goto B125; } elseif ($t35 === 2) { goto B132; } else { goto B131; }
B132:
if ((((namespace\__loadI32(((($l14 < -6917529027641081856)) ? (($l4 + 344) & 0xFFFFFFFF) : $l16))) !== 1836020326))) { goto B125; }
if ((($l14 >= 1))) { goto B130; }
goto B124;
B131:
$l1 = (($l14 < -6917529027641081856)) ? (($l4 + 344) & 0xFFFFFFFF) : $l16;
if ((((namespace\__loadI3216U($l1)) !== 29793))) { goto B129; }
if ((($l14 < 1))) { goto B124; }
B130:
namespace\f64(($l4 + 344) & 0xFFFFFFFF);
goto B124;
B129:
$l1 = (int)(((namespace\__loadI3216U($l1)) === 28265));
B125:
if ((($l14 < 1))) { goto B156; }
namespace\f64(($l4 + 344) & 0xFFFFFFFF);
B156:
$l17 = 1;
$l18 = 1;
$l19 = 0.5;
if ((($l1 === 0))) { goto B102; }
B124:
$l20 = ($l12 + 24) & 0xFFFFFFFF;
$l21 = (($l4 + 296) & 0xFFFFFFFF) | 4;
$l9 = 0.0;
$l10 = 0.5;
$l17 = 1;
$l14 = 0;
$l18 = 1;
$l19 = 0.5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B177; }
$l5 = 1;
goto B102;
B177:
$l22 = namespace\__mul32((($l14 & 0xFFFFFFFF)), 24);
F884::run(($l4 + 72) & 0xFFFFFFFF, ($l12 + $l22) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 336, $l5);
$l15 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 328, $l15);
namespace\__storeI32($l4 + 324, (namespace\__loadI32($l4 + 76)));
$l16 = (namespace\__loadI32($l4 + 72));
namespace\__storeI32($l4 + 320, $l16);
$l1 = 0;
$l23 = (int)(($l5 < -6917529027641081856));
$l15 = namespace\__add64((($l23) ? (((($l5 >> 56) & 255)) & 31) : $l15), -2);
if ((((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B197; }
$t51 = ($l15 & 0xFFFFFFFF);
if ($t51 === 0) { goto B202; } elseif ($t51 === 1) { goto B197; } elseif ($t51 === 2) { goto B203; } else { goto B202; }
B203:
if ((((namespace\__loadI32((($l23) ? (($l4 + 320) & 0xFFFFFFFF) : $l16))) !== 1836020326))) { goto B197; }
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B197; }
if ((($l5 < 1))) { goto B213; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
B213:
F884::run(($l4 + 48) & 0xFFFFFFFF, ($l12 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 208, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 48)));
F883::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 40));
$l15 = (namespace\__loadI64($l4 + 32));
if ((((namespace\__loadI64($l4 + 208)) < 1))) { goto B230; }
namespace\f64(($l4 + 192) & 0xFFFFFFFF);
B230:
$l9 = (($l15 === 1)) ? (\unpack('e', \pack('q', $l5))[1]) : $l9;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
B202:
$l1 = (int)(((namespace\__loadI3216U((($l23) ? (($l4 + 320) & 0xFFFFFFFF) : $l16))) === 29793));
B197:
if ((($l5 < 1))) { goto B243; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
B243:
if ((($l1 === 0))) { goto B249; }
namespace\__storeI64($l21, 0);
namespace\__storeI64($l21 + 8, 0);
namespace\__storeI32($l21 + 16, 0);
namespace\__storeI32($l4 + 296, 1097744);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l20 + $l22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B248; }
F884::run(($l4 + 8) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 288, $l5);
$l15 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 280, $l15);
namespace\__storeI32($l4 + 276, (namespace\__loadI32($l4 + 12)));
$l23 = (namespace\__loadI32($l4 + 8));
namespace\__storeI32($l4 + 272, $l23);
$l16 = 0;
$l22 = (int)(($l5 < -6917529027641081856));
$l15 = namespace\__add64((($l22) ? (((($l5 >> 56) & 255)) & 31) : $l15), -2);
if ((((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B275; }
$t72 = ($l15 & 0xFFFFFFFF);
if ($t72 === 0) { goto B281; } elseif ($t72 === 1) { goto B275; } elseif ($t72 === 2) { goto B280; } else { goto B281; }
B281:
if ((((namespace\__loadI3216U((($l22) ? (($l4 + 272) & 0xFFFFFFFF) : $l23))) !== 28265))) { goto B275; }
if ((($l5 < 1))) { goto B248; }
namespace\f64(($l4 + 272) & 0xFFFFFFFF);
goto B248;
B280:
$l16 = (int)(((namespace\__loadI32((($l22) ? (($l4 + 272) & 0xFFFFFFFF) : $l23))) === 1836020326));
B275:
if ((($l5 < 1))) { goto B296; }
namespace\f64(($l4 + 272) & 0xFFFFFFFF);
B296:
if (($l16)) { goto B248; }
$l5 = (namespace\__loadI64($l4 + 312));
$t80 = namespace\__loadI64($l4 + 304);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t80) === 0))) { goto B303; }
namespace\f187(($l4 + 296) & 0xFFFFFFFF, 1094304, 1, 76399595);
B303:
$t82 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l16 = (int)(($l5 < -6917529027641081856));
$t84 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
F92::run(($l4 + 296) & 0xFFFFFFFF, ($l16) ? $l1 : $t82, ($l16) ? (((($l5 >> 56) & 255)) & 31) : $t84, 76399595);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B249:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B248:
$l5 = (namespace\__loadI64($l4 + 312));
$t86 = namespace\__loadI64($l4 + 304);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t86) === 0))) { goto B325; }
F1993::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 312)) < 1))) { goto B332; }
namespace\f64(($l4 + 296) & 0xFFFFFFFF);
B332:
$l17 = (namespace\__loadI328U($l4 + 264));
$l10 = (namespace\__loadF64($l4 + 256));
$l18 = (namespace\__loadI328U($l4 + 248));
$l19 = (namespace\__loadF64($l4 + 240));
continue 1;
B325:
if ((($l5 < 1))) { continue 1; }
namespace\f64(($l4 + 296) & 0xFFFFFFFF);
continue 1;
}
B103:
$l17 = 1;
$l18 = 1;
$l19 = 0.5;
B102:
namespace\f346($l12, $l13, $l11);
$l1 = 0;
F1990::run(($l4 + 216) & 0xFFFFFFFF, $l7, $l8, $l5, $l2, $l3, 1, 0);
$t95 = namespace\__loadI64($l4 + 384);
namespace\f346($l7, $l8, $t95);
$t96 = namespace\__loadI64($l4 + 224);
if ((((1 ^ \PHP_INT_MIN) < ($t96 ^ \PHP_INT_MIN)))) { goto B363; }
if ((((namespace\__loadI64($l4 + 232)) === 0))) { goto B66; }
namespace\f85((namespace\__loadI6432U($l4 + 216)));
goto B66;
B363:
namespace\__storeI328($l0 + 58, $l6);
namespace\__storeF64($l0 + 48, $l10);
namespace\__storeF64($l0 + 40, $l19);
namespace\__storeF64($l0 + 32, $l9);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l1, (namespace\__loadI64($l4 + 216)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l4 + 224)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l4 + 232)));
$l1 = 1;
namespace\__storeI328($l0 + 57, $l17 & 1);
namespace\__storeI328($l0 + 56, $l18 & 1);
B66:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 496) & 0xFFFFFFFF;
}
}
