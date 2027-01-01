<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2242 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if ((($l2 === 0))) { goto B23; }
namespace\f188($l0, 1235528);
$l9 = (namespace\__loadF64($l1 + 8));
$l10 = (namespace\__loadF64($l1));
namespace\f188($l0, 1247360);
F209::run(($l8 + 312) & 0xFFFFFFFF, $l10);
$l11 = (namespace\__loadI64($l8 + 328));
namespace\__storeI64($l8 + 864, $l11);
namespace\__storeI64($l8 + 856, (namespace\__loadI64($l8 + 320)));
namespace\__storeI64($l8 + 848, (namespace\__loadI64($l8 + 312)));
namespace\f188($l0, ($l8 + 848) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B41; }
namespace\f64(($l8 + 848) & 0xFFFFFFFF);
B41:
namespace\f99($l0, 32);
F209::run(($l8 + 288) & 0xFFFFFFFF, $l9);
$l11 = (namespace\__loadI64($l8 + 304));
namespace\__storeI64($l8 + 840, $l11);
namespace\__storeI64($l8 + 832, (namespace\__loadI64($l8 + 296)));
namespace\__storeI64($l8 + 824, (namespace\__loadI64($l8 + 288)));
namespace\f188($l0, ($l8 + 824) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B56; }
namespace\f64(($l8 + 824) & 0xFFFFFFFF);
B56:
$l12 = (int)(($l7 > (0.0)));
$l13 = $l12 & ((int)(((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))));
$l14 = (\is_int($v64 = 0 - $l2) ? $v64 : namespace\__sub64(0, $l2));
$l10 = $l7 * (0.5);
$l15 = $l3 & $l12;
$l12 = (($l8 + 896) & 0xFFFFFFFF) | 4;
$l16 = $l3 & 1;
$l17 = $l1;
$l11 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l18 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B77; }
if ((((((int)((((\is_int($v64 = $l14 + $l11) ? $v64 : namespace\__add64($l14, $l11))) === 1))) & $l15) === 0))) { goto B74; }
B77:
$l19 = ($l1 + (((((namespace\__remu64($l18, $l2)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l19 + 8));
$l9 = (namespace\__loadF64($l19));
if (($l13)) { goto B90; }
namespace\f188($l0, 1246616);
goto B89;
B90:
if ((!namespace\__ltu64(((\is_int($v64 = $l11 + -2) ? $v64 : namespace\__add64($l11, -2))), $l2))) { goto B73; }
$l20 = (namespace\__loadF64((($l17 + 8) & 0xFFFFFFFF)));
$l21 = (namespace\__loadF64($l17));
if (($l16)) { goto B103; }
$l19 = 0;
if ((($l11 === 2))) { goto B102; }
B103:
$l19 = ((namespace\__remu64((namespace\__add64(((\is_int($v64 = $l2 + $l11) ? $v64 : namespace\__add64($l2, $l11))), -3)), $l2)) & 0xFFFFFFFF);
B102:
$l19 = ($l1 + (($l19 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64($l19 + 8));
$l23 = (namespace\__loadF64($l19));
if (($l16)) { goto B118; }
$l24 = $l18;
if ((($l2 === $l11))) { goto B117; }
B118:
$l24 = namespace\__remu64($l11, $l2);
B117:
namespace\__store24($l8 + 920, 0, 2, 1066079);
$l19 = ($l1 + (((($l24 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l25 = (namespace\__loadF64($l19 + 8));
$l26 = (namespace\__loadF64($l19));
F209::run(($l8 + 120) & 0xFFFFFFFF, $l21 + ($l10 * ($l9 - $l23)));
namespace\__storeI64($l8 + 816, (namespace\__loadI64($l8 + 136)));
namespace\__storeI64($l8 + 808, (namespace\__loadI64($l8 + 128)));
namespace\__storeI64($l8 + 800, (namespace\__loadI64($l8 + 120)));
namespace\f192(($l8 + 800) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 816)) < 1))) { goto B144; }
namespace\f64(($l8 + 800) & 0xFFFFFFFF);
B144:
namespace\f187(($l8 + 920) & 0xFFFFFFFF, 1094620, 1, 2570252327);
F209::run(($l8 + 96) & 0xFFFFFFFF, $l20 + ($l10 * ($l7 - $l22)));
namespace\__storeI64($l8 + 792, (namespace\__loadI64($l8 + 112)));
namespace\__storeI64($l8 + 784, (namespace\__loadI64($l8 + 104)));
namespace\__storeI64($l8 + 776, (namespace\__loadI64($l8 + 96)));
namespace\f192(($l8 + 776) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 792)) < 1))) { goto B159; }
namespace\f64(($l8 + 776) & 0xFFFFFFFF);
B159:
namespace\f187(($l8 + 920) & 0xFFFFFFFF, 1094620, 1, 2570252327);
F209::run(($l8 + 72) & 0xFFFFFFFF, $l9 - ($l10 * ($l26 - $l21)));
namespace\__storeI64($l8 + 768, (namespace\__loadI64($l8 + 88)));
namespace\__storeI64($l8 + 760, (namespace\__loadI64($l8 + 80)));
namespace\__storeI64($l8 + 752, (namespace\__loadI64($l8 + 72)));
namespace\f192(($l8 + 752) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 768)) < 1))) { goto B174; }
namespace\f64(($l8 + 752) & 0xFFFFFFFF);
B174:
namespace\f187(($l8 + 920) & 0xFFFFFFFF, 1094620, 1, 2570252327);
F209::run(($l8 + 48) & 0xFFFFFFFF, $l7 - ($l10 * ($l25 - $l20)));
namespace\__storeI64($l8 + 744, (namespace\__loadI64($l8 + 64)));
namespace\__storeI64($l8 + 736, (namespace\__loadI64($l8 + 56)));
namespace\__storeI64($l8 + 728, (namespace\__loadI64($l8 + 48)));
namespace\f192(($l8 + 728) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 744)) < 1))) { goto B189; }
namespace\f64(($l8 + 728) & 0xFFFFFFFF);
B189:
namespace\f187(($l8 + 920) & 0xFFFFFFFF, 1094620, 1, 2570252327);
namespace\f188($l0, ($l8 + 920) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 936)) < 1))) { goto B89; }
namespace\f64(($l8 + 920) & 0xFFFFFFFF);
B89:
namespace\__storeI64($l12, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI32($l12 + 16, 0);
namespace\__storeI32($l8 + 896, 1098060);
F209::run(($l8 + 24) & 0xFFFFFFFF, $l9);
namespace\__storeI64($l8 + 720, (namespace\__loadI64($l8 + 40)));
namespace\__storeI64($l8 + 712, (namespace\__loadI64($l8 + 32)));
namespace\__storeI64($l8 + 704, (namespace\__loadI64($l8 + 24)));
namespace\f192(($l8 + 704) & 0xFFFFFFFF, ($l8 + 896) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 720)) < 1))) { goto B214; }
namespace\f64(($l8 + 704) & 0xFFFFFFFF);
B214:
namespace\f187(($l8 + 896) & 0xFFFFFFFF, 1094620, 1, 2570252327);
F209::run($l8, $l7);
namespace\__storeI64($l8 + 696, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l8 + 688, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l8 + 680, (namespace\__loadI64($l8)));
namespace\f192(($l8 + 680) & 0xFFFFFFFF, ($l8 + 896) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 696)) < 1))) { goto B229; }
namespace\f64(($l8 + 680) & 0xFFFFFFFF);
B229:
namespace\f188($l0, ($l8 + 896) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 912)) < 1))) { goto B236; }
namespace\f64(($l8 + 896) & 0xFFFFFFFF);
B236:
if ((($l18 === -1))) { goto B72; }
$l17 = ($l17 + 16) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B74:
if (((($l3 & 1) === 0))) { goto B249; }
namespace\f188($l0, 1234616);
B249:
if (((namespace\__loadI328U($l6)))) { goto B254; }
$l11 = 0;
$l2 = 4;
$l12 = 0;
$l17 = 1058378;
goto B70;
B254:
namespace\f183(($l8 + 624) & 0xFFFFFFFF, $l6, 1245968);
F247::run(($l8 + 264) & 0xFFFFFFFF, ($l8 + 624) & 0xFFFFFFFF, $l5);
$l11 = (namespace\__loadI64($l8 + 280));
$l2 = (namespace\__loadI64($l8 + 272));
$l12 = (namespace\__loadI32($l8 + 268));
$l17 = (namespace\__loadI32($l8 + 264));
if ((((namespace\__loadI328U($l8 + 624)) > 1))) { goto B71; }
goto B70;
B73:
namespace\f48(1285126163, 68);
namespace\__trap();
B72:
namespace\f45(1285126163, 193);
namespace\__trap();
B71:
namespace\f179(($l8 + 624) & 0xFFFFFFFF);
B70:
namespace\__storeI64($l8 + 888, $l11);
namespace\__storeI64($l8 + 880, $l2);
namespace\__storeI32($l8 + 876, $l12);
namespace\__storeI32($l8 + 872, $l17);
namespace\f183(($l8 + 568) & 0xFFFFFFFF, $l6, 1234976);
$l7 = (namespace\f196(($l8 + 568) & 0xFFFFFFFF, 0.22));
if ((((namespace\__loadI328U($l8 + 568)) < 2))) { goto B294; }
namespace\f179(($l8 + 568) & 0xFFFFFFFF);
B294:
namespace\f188($l0, 1232952);
F191::run(($l8 + 240) & 0xFFFFFFFF, ($l8 + 872) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l8 + 256));
namespace\__storeI64($l8 + 560, $l2);
namespace\__storeI64($l8 + 552, (namespace\__loadI64($l8 + 248)));
namespace\__storeI64($l8 + 544, (namespace\__loadI64($l8 + 240)));
if ((($l11 < 1))) { goto B309; }
namespace\f64(($l8 + 872) & 0xFFFFFFFF);
B309:
namespace\f188($l0, ($l8 + 544) & 0xFFFFFFFF);
if ((($l2 < 1))) { goto B315; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B315:
namespace\f188($l0, 1233000);
F209::run(($l8 + 216) & 0xFFFFFFFF, $l7);
$l11 = (namespace\__loadI64($l8 + 232));
namespace\__storeI64($l8 + 536, $l11);
namespace\__storeI64($l8 + 528, (namespace\__loadI64($l8 + 224)));
namespace\__storeI64($l8 + 520, (namespace\__loadI64($l8 + 216)));
namespace\f188($l0, ($l8 + 520) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B330; }
namespace\f64(($l8 + 520) & 0xFFFFFFFF);
B330:
namespace\f188($l0, 1232616);
namespace\f183(($l8 + 464) & 0xFFFFFFFF, $l4, 1245968);
F247::run(($l8 + 192) & 0xFFFFFFFF, ($l8 + 464) & 0xFFFFFFFF, $l5);
$l11 = (namespace\__loadI64($l8 + 208));
namespace\__storeI64($l8 + 456, $l11);
namespace\__storeI64($l8 + 448, (namespace\__loadI64($l8 + 200)));
namespace\__storeI64($l8 + 440, (namespace\__loadI64($l8 + 192)));
if ((((namespace\__loadI328U($l8 + 464)) < 2))) { goto B345; }
namespace\f179(($l8 + 464) & 0xFFFFFFFF);
B345:
F191::run(($l8 + 168) & 0xFFFFFFFF, ($l8 + 440) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l8 + 184));
namespace\__storeI64($l8 + 432, $l2);
namespace\__storeI64($l8 + 424, (namespace\__loadI64($l8 + 176)));
namespace\__storeI64($l8 + 416, (namespace\__loadI64($l8 + 168)));
if ((($l11 < 1))) { goto B359; }
namespace\f64(($l8 + 440) & 0xFFFFFFFF);
B359:
namespace\f188($l0, ($l8 + 416) & 0xFFFFFFFF);
if ((($l2 < 1))) { goto B365; }
namespace\f64(($l8 + 416) & 0xFFFFFFFF);
B365:
namespace\f188($l0, 1232880);
namespace\f183(($l8 + 360) & 0xFFFFFFFF, $l4, 1247696);
$l7 = (namespace\f196(($l8 + 360) & 0xFFFFFFFF, 2.0));
if ((((namespace\__loadI328U($l8 + 360)) < 2))) { goto B374; }
namespace\f179(($l8 + 360) & 0xFFFFFFFF);
B374:
F209::run(($l8 + 144) & 0xFFFFFFFF, $l7);
$l11 = (namespace\__loadI64($l8 + 160));
namespace\__storeI64($l8 + 352, $l11);
namespace\__storeI64($l8 + 344, (namespace\__loadI64($l8 + 152)));
namespace\__storeI64($l8 + 336, (namespace\__loadI64($l8 + 144)));
namespace\f188($l0, ($l8 + 336) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B389; }
namespace\f64(($l8 + 336) & 0xFFFFFFFF);
B389:
namespace\f188($l0, 1235912);
F525::run($l0, $l4);
namespace\f188($l0, 1232688);
B23:
$__bloodpdfEngineG0 = ($l8 + 944) & 0xFFFFFFFF;
}
}
