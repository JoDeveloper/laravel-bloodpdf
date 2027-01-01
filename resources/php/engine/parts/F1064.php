<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1064 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 264) & 0xFFFFFFFF, 0, 40);
namespace\f65(($l4 + 120) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l4 + 424, (namespace\__loadI64($l4 + 136)));
namespace\__storeI64($l4 + 416, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l4 + 408, (namespace\__loadI64($l4 + 120)));
F884::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 400, $l5);
namespace\__storeI64($l4 + 392, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 384, (namespace\__loadI64($l4 + 96)));
$l1 = (namespace\f343(($l4 + 384) & 0xFFFFFFFF, 1227720));
if ((($l5 < 1))) { goto B60; }
namespace\f64(($l4 + 384) & 0xFFFFFFFF);
B60:
$l6 = $l1 & 1;
if ((($l6 === 0))) { goto B67; }
F1051::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF, 1227720);
if ((((namespace\__loadI64($l4 + 424)) >= 1))) { goto B66; }
goto B65;
B67:
F1051::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 408) & 0xFFFFFFFF, 1227816);
if ((((namespace\__loadI64($l4 + 424)) < 1))) { goto B65; }
B66:
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B65:
$l1 = 0;
if ((((namespace\__loadI328U($l4 + 352)) === 0))) { goto B85; }
namespace\__storeI64($l4 + 344, (namespace\__loadI64($l4 + 376)));
namespace\__storeI64($l4 + 336, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 328, (namespace\__loadI64($l4 + 360)));
F1024::run(($l4 + 304) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l4 + 344)) < 1))) { goto B96; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
B96:
$l7 = (namespace\__loadI32($l4 + 304));
$l8 = (namespace\__loadI64($l4 + 312));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B104; }
$t23 = namespace\__loadI64($l4 + 320);
namespace\f346($l7, $l8, $t23);
goto B85;
B104:
$l9 = ($l0 + 8) & 0xFFFFFFFF;
F1989::run(($l4 + 264) & 0xFFFFFFFF, $l7);
namespace\__storeI64($l4 + 244, 0);
namespace\__storeI32($l4 + 240, 1097744);
namespace\__storeI64($l4 + 252, 0);
namespace\__storeI32($l4 + 260, 0);
$l10 = (namespace\__loadI328U($l4 + 288));
$l11 = $l10 & 1;
$l12 = (namespace\__loadI328U($l4 + 296));
$l13 = (namespace\__loadI32($l4 + 292));
$l14 = (namespace\__loadI64($l4 + 280));
$l15 = (namespace\__loadI64($l4 + 272));
$l5 = $l15;
$l16 = (namespace\__loadI32($l4 + 264));
$l1 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B134; }
$l17 = (namespace\__loadI64($l4 + 256));
$t32 = namespace\__loadI64($l4 + 248);
if (((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t32) === 0))) { goto B139; }
namespace\f187(($l4 + 240) & 0xFFFFFFFF, 1094304, 1, 4101181969);
B139:
$t34 = namespace\__loadI32($l1);
$l17 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l18 = (int)(($l17 < -6917529027641081856));
$t36 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
F92::run(($l4 + 240) & 0xFFFFFFFF, ($l18) ? $l1 : $t34, ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t36, 4101181969);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B134:
namespace\f346($l16, $l15, $l14);
F884::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 88));
$l17 = (namespace\__loadI64($l4 + 80));
$l1 = (namespace\__loadI32($l4 + 76));
$l18 = (namespace\__loadI32($l4 + 72));
if ((((namespace\__loadI64($l4 + 256)) < 1))) { goto B168; }
namespace\f64(($l4 + 240) & 0xFFFFFFFF);
B168:
namespace\__storeI64($l4 + 232, $l5);
namespace\__storeI64($l4 + 224, $l17);
namespace\__storeI32($l4 + 220, $l1);
namespace\__storeI32($l4 + 216, $l18);
if (((((namespace\f66(($l4 + 216) & 0xFFFFFFFF, 1227840)) & 1) === 0))) { goto B180; }
namespace\f67(($l4 + 32) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 3, (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l17);
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4 + 32)));
if ((((namespace\__loadI64($l4 + 232)) < 1))) { goto B191; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B191:
namespace\f65(($l4 + 8) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 208, $l5);
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 8)));
if ((((namespace\__loadI64($l4 + 160)) < 1))) { goto B205; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B205:
$l11 = 1;
$l1 = (namespace\f63(1227600, ($l4 + 192) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B214; }
namespace\f64(($l4 + 192) & 0xFFFFFFFF);
B214:
if ((($l1 < 12))) { goto B179; }
$l19 = 180.0;
$l20 = 0;
goto B178;
B180:
if (((namespace\f885(($l4 + 216) & 0xFFFFFFFF, 1228440)) & 1)) { goto B226; }
if (((namespace\f885(($l4 + 216) & 0xFFFFFFFF, 1228416)) & 1)) { goto B226; }
if (((namespace\f885(($l4 + 216) & 0xFFFFFFFF, 1228320)) & 1)) { goto B226; }
if (((((namespace\f885(($l4 + 216) & 0xFFFFFFFF, 1228392)) & 1) === 0))) { goto B225; }
B226:
F883::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 64));
$l17 = (namespace\__loadI64($l4 + 56));
if ((((namespace\__loadI64($l4 + 232)) < 1))) { goto B245; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B245:
$l1 = (int)(($l17 === 1));
$l19 = ($l1) ? (\unpack('e', \pack('q', $l5))[1]) : (180.0);
$l11 = ($l1) ? 1 : $l11;
$l20 = 0;
goto B178;
B225:
$l19 = 180.0;
$l20 = 0;
if ((($l5 < 1))) { goto B178; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
goto B178;
B179:
$l19 = (namespace\__loadF64((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1227928));
$l20 = (namespace\__loadI328U($l1 + 1227912));
B178:
F1990::run(($l4 + 168) & 0xFFFFFFFF, $l7, $l8, $l11, $l2, $l3, 0, 0);
$l5 = (namespace\__loadI64($l4 + 176));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B270; }
if ((((namespace\__loadI64($l4 + 184)) === 0))) { goto B275; }
namespace\f85((namespace\__loadI6432U($l4 + 168)));
B275:
$t78 = namespace\__loadI64($l4 + 320);
namespace\f346($l7, $l8, $t78);
$l1 = 0;
goto B85;
B270:
if (((($l10 & 1) === 0))) { goto B288; }
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) <= namespace\__s32(0)))) { goto B291; }
$l1 = (F1991::run($l7, $l8, $l11));
$t82 = namespace\__loadI64($l4 + 320);
namespace\f346($l7, $l8, $t82);
if (($l1 & 255)) { goto B287; }
$l14 = (namespace\__loadI64($l4 + 184));
$l21 = (namespace\__loadI32($l4 + 168));
namespace\__storeI64($l4 + 480, 0);
namespace\__storeI64($l4 + 488, 0);
namespace\__storeI64($l4 + 496, 0);
$l11 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l7 = ((($l4 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = (namespace\__loadI3216U($l4 + 478));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l8;
if ((($l5 === $l11))) { goto B315; }
$l3 = ($l21 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l3 + 32));
$l23 = (namespace\__loadI328U($l3 + 37));
$l24 = (namespace\__loadF64($l3 + 8));
$l25 = (namespace\__loadF64($l3));
$l8 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l1 = ($l21 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l1 + 24));
$l27 = (namespace\__loadF64($l1 + 16));
$l22 = (namespace\__loadI3216U($l1 + 38));
$l2 = (namespace\__loadI328U($l1 + 37));
$l28 = (namespace\__loadI328U($l1 + 36));
$l16 = (namespace\__loadI328U($l1 + 35));
$l10 = (namespace\__loadI328U($l1 + 34));
$l29 = (namespace\__loadI328U($l1 + 33));
$l30 = (namespace\__loadI328U($l1 + 32));
$l31 = (namespace\__loadF64($l1 + 8));
$l32 = (namespace\__loadF64($l1));
if (((((int)(($l5 === 0))) === 0))) { goto B352; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 432) & 0xFFFFFFFF, $l3, 40);
$t104 = namespace\f74(($l4 + 480) & 0xFFFFFFFF, 40, 3303775171);
namespace\__copy($__bloodpdfEngineM, $t104, ($l4 + 432) & 0xFFFFFFFF, 40);
B352:
if ((($l24 != (0.0)))) { goto B314; }
if ((($l31 != (0.0)))) { goto B314; }
if (($l23 & 1)) { goto B314; }
if (($l2 & 1)) { goto B314; }
if (((((int)(($l32 > ($l25 + (0.0001))))) === 0))) { goto B314; }
$l33 = $l32 - $l25;
$l34 = namespace\__fdiv(((float)($l18 >> (24 & 31))), (255.0));
$l35 = namespace\__fdiv(((float)($l16 & 255)), (255.0));
$l36 = namespace\__fdiv(((float)($l10 & 255)), (255.0));
$l37 = namespace\__fdiv(((float)($l29 & 255)), (255.0));
$l38 = namespace\__fdiv(((float)($l30 & 255)), (255.0));
$l39 = namespace\__fdiv(((float)(($l18 >> (16 & 31)) & 255)), (255.0));
$l40 = namespace\__fdiv(((float)(($l18 >> (8 & 31)) & 255)), (255.0));
$l41 = namespace\__fdiv(((float)($l18 & 255)), (255.0));
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 48))) { goto B314; }
namespace\__storeI328($l4 + 576, 1);
namespace\__storeF64($l4 + 568, $l34);
namespace\__storeF64($l4 + 560, $l39);
namespace\__storeF64($l4 + 552, $l40);
namespace\__storeF64($l4 + 544, $l41);
namespace\__storeI328($l4 + 536, 1);
namespace\__storeF64($l4 + 528, $l35);
namespace\__storeF64($l4 + 520, $l36);
namespace\__storeF64($l4 + 512, $l37);
namespace\__storeF64($l4 + 504, $l38);
$l24 = namespace\__fdiv((namespace\__u64tof($l5)), (48.0));
F1992::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 544) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF, (1.0) - $l24, $l24, 1.0, $l13, $l12);
$l24 = $l25 + ($l24 * $l33);
if ((((namespace\__loadI328U($l4 + 624)) !== 1))) { goto B397; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 584) & 0xFFFFFFFF, $l7, 40);
F1053::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF);
$l17 = ((namespace\__loadI6432U($l4 + 624)) << (8 & 63)) | 1;
goto B396;
B397:
$l17 = 0;
B396:
$l1 = (namespace\f74(($l4 + 480) & 0xFFFFFFFF, 40, 3303775171));
namespace\__storeI64($l1 + 8, 0);
namespace\__storeF64($l1, $l24);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI32($l1 + 36, 0);
namespace\__storeI32($l1 + 32, ((($l17 & 255) === 0)) ? $l18 : ((((($l17 >> 8) & 72057594037927935)) & 0xFFFFFFFF)));
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B315:
namespace\__storeI3216($l4 + 478, $l22);
if ((($l14 === 0))) { goto B422; }
namespace\f85($l21);
B422:
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4 + 496)));
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 480)));
goto B287;
B314:
$l1 = (namespace\f74(($l4 + 480) & 0xFFFFFFFF, 40, 3303775171));
namespace\__storeF64($l1 + 24, $l26);
namespace\__storeF64($l1 + 16, $l27);
namespace\__storeI3216($l1 + 38, $l22);
namespace\__storeI328($l1 + 37, $l2);
namespace\__storeI328($l1 + 36, $l28);
namespace\__storeI328($l1 + 35, $l16);
namespace\__storeI328($l1 + 34, $l10);
namespace\__storeI328($l1 + 33, $l29);
namespace\__storeI328($l1 + 32, $l30);
namespace\__storeF64($l1 + 8, $l31);
namespace\__storeF64($l1, $l32);
continue 1;
}
B291:
$t120 = namespace\__loadI64($l4 + 320);
namespace\f346($l7, $l8, $t120);
goto B287;
B288:
$t121 = namespace\__loadI64($l4 + 320);
namespace\f346($l7, $l8, $t121);
B287:
namespace\__storeF64($l0 + 32, $l19);
namespace\__storeI64($l9, (namespace\__loadI64($l4 + 168)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l4 + 176)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l4 + 184)));
namespace\__storeI328($l0 + 74, $l20);
namespace\__storeI328($l0 + 72, $l6);
namespace\__storeI328($l0 + 73, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI64($l0 + 48, 0);
namespace\__storeI64($l0 + 64, 0);
namespace\__storeI64($l0 + 56, 4607182418800017408);
$l1 = 1;
B85:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 672) & 0xFFFFFFFF;
}
}
