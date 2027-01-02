<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1101 {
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
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 256) & 0xFFFFFFFF, 0, 40);
namespace\f65(($l4 + 112) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l4 + 416, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l4 + 408, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l4 + 400, (namespace\__loadI64($l4 + 112)));
F284::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 392, $l5);
namespace\__storeI64($l4 + 384, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 376, (namespace\__loadI64($l4 + 88)));
$l1 = (namespace\f325(($l4 + 376) & 0xFFFFFFFF, 1225616));
if ((($l5 < 1))) { goto B42; }
namespace\f64(($l4 + 376) & 0xFFFFFFFF);
B42:
$l6 = $l1 & 1;
if ((($l6 === 0))) { goto B49; }
F1088::run(($l4 + 344) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF, 1225616);
if ((((namespace\__loadI64($l4 + 416)) >= 1))) { goto B48; }
goto B47;
B49:
F1088::run(($l4 + 344) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF, 1225712);
if ((((namespace\__loadI64($l4 + 416)) < 1))) { goto B47; }
B48:
namespace\f64(($l4 + 400) & 0xFFFFFFFF);
B47:
$l1 = 0;
if ((((namespace\__loadI328U($l4 + 344)) === 0))) { goto B67; }
namespace\__storeI64($l4 + 336, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 328, (namespace\__loadI64($l4 + 360)));
namespace\__storeI64($l4 + 320, (namespace\__loadI64($l4 + 352)));
F1062::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l4 + 336)) < 1))) { goto B78; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
B78:
$l7 = (namespace\__loadI32($l4 + 296));
$l8 = (namespace\__loadI64($l4 + 304));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B86; }
$t23 = namespace\__loadI64($l4 + 312);
namespace\f315($l7, $l8, $t23);
goto B67;
B86:
$l9 = ($l0 + 8) & 0xFFFFFFFF;
F2009::run(($l4 + 256) & 0xFFFFFFFF, $l7);
namespace\__storeI64($l4 + 236, 0);
namespace\__storeI32($l4 + 232, 1098293);
namespace\__storeI64($l4 + 244, 0);
namespace\__storeI32($l4 + 252, 0);
$l10 = (namespace\__loadI328U($l4 + 280));
$l11 = $l10 & 1;
$l12 = (namespace\__loadI328U($l4 + 288));
$l13 = (namespace\__loadI32($l4 + 284));
$l14 = (namespace\__loadI64($l4 + 272));
$l15 = (namespace\__loadI64($l4 + 264));
$l5 = $l15;
$l16 = (namespace\__loadI32($l4 + 256));
$l1 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B116; }
$l17 = (namespace\__loadI64($l4 + 248));
$t32 = namespace\__loadI64($l4 + 240);
if (((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t32) === 0))) { goto B121; }
namespace\f179(($l4 + 232) & 0xFFFFFFFF, 1094853, 1, 4101181969);
B121:
$t34 = namespace\__loadI32($l1);
$l17 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l18 = (int)(($l17 < -6917529027641081856));
$t36 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
F88::run(($l4 + 232) & 0xFFFFFFFF, ($l18) ? $l1 : $t34, ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t36, 4101181969);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B116:
namespace\f315($l16, $l15, $l14);
F284::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 232) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 80));
$l17 = (namespace\__loadI64($l4 + 72));
$l1 = (namespace\__loadI32($l4 + 68));
$l18 = (namespace\__loadI32($l4 + 64));
if ((((namespace\__loadI64($l4 + 248)) < 1))) { goto B150; }
namespace\f64(($l4 + 232) & 0xFFFFFFFF);
B150:
namespace\__storeI64($l4 + 224, $l5);
namespace\__storeI64($l4 + 216, $l17);
namespace\__storeI32($l4 + 212, $l1);
namespace\__storeI32($l4 + 208, $l18);
if (((((namespace\f66(($l4 + 208) & 0xFFFFFFFF, 1225736)) & 1) === 0))) { goto B162; }
namespace\f67(($l4 + 24) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 3, (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l17);
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 136, (namespace\__loadI64($l4 + 24)));
if ((((namespace\__loadI64($l4 + 224)) < 1))) { goto B173; }
namespace\f64(($l4 + 208) & 0xFFFFFFFF);
B173:
namespace\f65($l4, ($l4 + 136) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 200, $l5);
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4)));
if ((((namespace\__loadI64($l4 + 152)) < 1))) { goto B187; }
namespace\f64(($l4 + 136) & 0xFFFFFFFF);
B187:
$l11 = 1;
$l1 = (namespace\f63(1225496, ($l4 + 184) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B196; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B196:
if ((($l1 < 12))) { goto B161; }
$l19 = 180.0;
$l20 = 0;
goto B160;
B162:
if (((namespace\f923(($l4 + 208) & 0xFFFFFFFF, 1226312)) & 1)) { goto B208; }
if (((namespace\f923(($l4 + 208) & 0xFFFFFFFF, 1226288)) & 1)) { goto B208; }
if (((namespace\f923(($l4 + 208) & 0xFFFFFFFF, 1226192)) & 1)) { goto B208; }
if (((((namespace\f923(($l4 + 208) & 0xFFFFFFFF, 1226264)) & 1) === 0))) { goto B207; }
B208:
F922::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 56));
$l17 = (namespace\__loadI64($l4 + 48));
if ((((namespace\__loadI64($l4 + 224)) < 1))) { goto B227; }
namespace\f64(($l4 + 208) & 0xFFFFFFFF);
B227:
$l1 = (int)(($l17 === 1));
$l19 = ($l1) ? (\unpack('e', \pack('q', $l5))[1]) : (180.0);
$l11 = ($l1) ? 1 : $l11;
$l20 = 0;
goto B160;
B207:
$l19 = 180.0;
$l20 = 0;
if ((($l5 < 1))) { goto B160; }
namespace\f64(($l4 + 208) & 0xFFFFFFFF);
goto B160;
B161:
$l19 = (namespace\__loadF64((($l1 << (3 & 31)) & 0xFFFFFFFF) + 1225824));
$l20 = (namespace\__loadI328U($l1 + 1225808));
B160:
F2010::run(($l4 + 160) & 0xFFFFFFFF, $l7, $l8, $l11, $l2, $l3, 0, 0);
$l5 = (namespace\__loadI64($l4 + 168));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B252; }
if ((((namespace\__loadI64($l4 + 176)) === 0))) { goto B257; }
namespace\f80((namespace\__loadI6432U($l4 + 160)));
B257:
$t78 = namespace\__loadI64($l4 + 312);
namespace\f315($l7, $l8, $t78);
$l1 = 0;
goto B67;
B252:
if (((($l10 & 1) === 0))) { goto B270; }
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) <= namespace\__s32(0)))) { goto B273; }
$l1 = (F2011::run($l7, $l8, $l11));
$t82 = namespace\__loadI64($l4 + 312);
namespace\f315($l7, $l8, $t82);
if (($l1 & 255)) { goto B269; }
$l14 = (namespace\__loadI64($l4 + 176));
$l16 = (namespace\__loadI32($l4 + 160));
namespace\__storeI64($l4 + 544, 0);
namespace\__storeI64($l4 + 552, 0);
namespace\__storeI64($l4 + 560, 0);
$l11 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l2 = ($l4 + 696) & 0xFFFFFFFF;
$l7 = ((($l4 + 464) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l3 = ((($l4 + 504) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l8;
if ((($l5 === $l11))) { goto B297; }
$l1 = ($l16 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l4 + 504) & 0xFFFFFFFF, $l1, 40);
$l8 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
namespace\__copy($__bloodpdfEngineM, ($l4 + 464) & 0xFFFFFFFF, ($l16 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF, 40);
if (((((int)(($l5 === 0))) === 0))) { goto B305; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 424) & 0xFFFFFFFF, $l1, 40);
$t88 = namespace\f69(($l4 + 544) & 0xFFFFFFFF, 40, 3303775171);
namespace\__copy($__bloodpdfEngineM, $t88, ($l4 + 424) & 0xFFFFFFFF, 40);
B305:
if ((((namespace\__loadF64($l4 + 512)) != (0.0)))) { goto B296; }
if ((((namespace\__loadF64($l4 + 472)) != (0.0)))) { goto B296; }
if (((namespace\__loadI328U($l4 + 541)) & 1)) { goto B296; }
if (((namespace\__loadI328U($l4 + 501)) & 1)) { goto B296; }
$l21 = (namespace\__loadF64($l4 + 464));
$l22 = (namespace\__loadF64($l4 + 504));
if (((((int)(($l21 > ($l22 + (0.0001))))) === 0))) { goto B296; }
$l23 = $l21 - $l22;
$l5 = 1;
$l18 = (namespace\__loadI32($l4 + 536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 48))) { goto B296; }
F2012::run(($l4 + 608) & 0xFFFFFFFF, $l3);
F2012::run(($l4 + 568) & 0xFFFFFFFF, $l7);
$l21 = namespace\__fdiv((namespace\__u64tof($l5)), (48.0));
F2013::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, (1.0) - $l21, $l21, 1.0, $l13, $l12);
$l21 = $l22 + ($l21 * $l23);
if ((((namespace\__loadI328U($l4 + 688)) !== 1))) { goto B344; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 648) & 0xFFFFFFFF, $l2, 40);
F1090::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 648) & 0xFFFFFFFF);
$l17 = ((namespace\__loadI6432U($l4 + 688)) << (8 & 63)) | 1;
goto B343;
B344:
$l17 = 0;
B343:
$l1 = (namespace\f69(($l4 + 544) & 0xFFFFFFFF, 40, 3303775171));
namespace\__storeI64($l1 + 8, 0);
namespace\__storeF64($l1, $l21);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI32($l1 + 36, 0);
namespace\__storeI32($l1 + 32, ((($l17 & 255) === 0)) ? $l18 : ((((($l17 >> 8) & 72057594037927935)) & 0xFFFFFFFF)));
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B297:
if ((($l14 === 0))) { goto B368; }
namespace\f80($l16);
B368:
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 560)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 552)));
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 544)));
goto B269;
B296:
$t110 = namespace\f69(($l4 + 544) & 0xFFFFFFFF, 40, 3303775171);
namespace\__copy($__bloodpdfEngineM, $t110, ($l4 + 464) & 0xFFFFFFFF, 40);
continue 1;
}
B273:
$t111 = namespace\__loadI64($l4 + 312);
namespace\f315($l7, $l8, $t111);
goto B269;
B270:
$t112 = namespace\__loadI64($l4 + 312);
namespace\f315($l7, $l8, $t112);
B269:
namespace\__storeF64($l0 + 32, $l19);
namespace\__storeI64($l9, (namespace\__loadI64($l4 + 160)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l4 + 168)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l4 + 176)));
namespace\__storeI328($l0 + 74, $l20);
namespace\__storeI328($l0 + 72, $l6);
namespace\__storeI328($l0 + 73, 0);
namespace\__storeI64($l0 + 40, 0);
namespace\__storeI64($l0 + 48, 0);
namespace\__storeI64($l0 + 64, 0);
namespace\__storeI64($l0 + 56, 4607182418800017408);
$l1 = 1;
B67:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 736) & 0xFFFFFFFF;
}
}
