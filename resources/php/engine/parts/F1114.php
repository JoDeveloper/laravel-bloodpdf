<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1114 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 528) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l3 + 312) & 0xFFFFFFFF, 0, 48);
namespace\f65(($l3 + 200) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l3 + 792, (namespace\__loadI64($l3 + 216)));
namespace\__storeI64($l3 + 784, (namespace\__loadI64($l3 + 208)));
namespace\__storeI64($l3 + 776, (namespace\__loadI64($l3 + 200)));
F284::run(($l3 + 176) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 192));
namespace\__storeI64($l3 + 768, $l5);
$l6 = (namespace\__loadI64($l3 + 184));
namespace\__storeI64($l3 + 760, $l6);
namespace\__storeI32($l3 + 756, (namespace\__loadI32($l3 + 180)));
$l1 = (namespace\__loadI32($l3 + 176));
namespace\__storeI32($l3 + 752, $l1);
$l7 = (int)(($l5 < -6917529027641081856));
if ((((($l7) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 4))) { goto B39; }
$l4 = (int)(((namespace\f21(($l7) ? (($l3 + 752) & 0xFFFFFFFF) : $l1, 1058549, 4)) === 0));
B39:
if ((($l5 < 1))) { goto B46; }
namespace\f64(($l3 + 752) & 0xFFFFFFFF);
B46:
if ((($l4 === 0))) { goto B52; }
if ((((namespace\__loadI64($l3 + 792)) < 1))) { goto B55; }
namespace\f64(($l3 + 776) & 0xFFFFFFFF);
B55:
$l4 = ($l0 + 2096) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2112)) === 0))) { goto B62; }
namespace\f80((namespace\__loadI6432U($l4)));
B62:
namespace\__zero24($l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B73; }
namespace\f80((namespace\__loadI6432U($l4)));
B73:
namespace\__zero24($l4);
$t19 = namespace\__loadI32($l0 + 2192);
$t20 = namespace\__loadI64($l0 + 2200);
$t21 = namespace\__loadI64($l0 + 2208);
F1115::run($t19, $t20, $t21);
namespace\__zero24($l0 + 2192);
$l4 = 1;
goto B51;
B52:
if (((namespace\f325(($l3 + 776) & 0xFFFFFFFF, 1235448)) & 1)) { goto B96; }
if (((((namespace\f325(($l3 + 776) & 0xFFFFFFFF, 1235880)) & 1) === 0))) { goto B95; }
B96:
F1062::run(($l3 + 288) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l3 + 792)) < 1))) { goto B105; }
namespace\f64(($l3 + 776) & 0xFFFFFFFF);
B105:
$l5 = 0;
$l8 = (namespace\__loadI64($l3 + 296));
if ((($l8 === 0))) { goto B112; }
$l9 = (namespace\__loadI64($l3 + 304));
$l10 = (namespace\__loadI32($l3 + 288));
namespace\f65(($l3 + 56) & 0xFFFFFFFF, $l10);
namespace\__storeI64($l3 + 704, 0);
namespace\__storeI64($l3 + 712, 0);
namespace\__storeI64($l3 + 720, 0);
namespace\__storeI64($l3 + 680, 0);
namespace\__storeI64($l3 + 688, 0);
namespace\__storeI64($l3 + 696, 0);
$l6 = (namespace\__loadI64($l3 + 72));
namespace\__storeI64($l3 + 744, $l6);
$l11 = (namespace\__loadI64($l3 + 64));
namespace\__storeI64($l3 + 736, $l11);
namespace\__storeI64($l3 + 728, (namespace\__loadI64($l3 + 56)));
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l11;
$l12 = ($l3 + 632) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B148; }
$t36 = namespace\__loadI32($l3 + 728);
$l11 = (namespace\__loadI64($l3 + 744));
$l13 = (((($l11 < -6917529027641081856)) ? (($l3 + 728) & 0xFFFFFFFF) : $t36) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l13 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l13;
$l1 = $l14;
if ((($l6 === $l5))) { goto B156; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = (namespace\__loadI328U($l4));
if ((($l7 > 32))) { goto B164; }
$l14 = ($l1 + 1) & 0xFFFFFFFF;
$l13 = ($l4 + 1) & 0xFFFFFFFF;
if (((((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1)) { continue 1; }
B164:
break;
}
$l11 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l7 === 34))) { goto B145; }
if ((($l7 === 39))) { goto B145; }
if ((($l7 !== 91))) { goto B140; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B187; }
$l5 = $l6;
goto B186;
B187:
if ((((namespace\__loadI328U($l4)) !== 93))) { goto B185; }
$l5 = $l11;
B186:
$l5 = namespace\__add64($l5, (((int)((($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))))));
continue 2;
B185:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B156:
if ((($l11 >= 1))) { goto B147; }
goto B146;
B148:
if ((((namespace\__loadI64($l3 + 744)) < 1))) { goto B146; }
B147:
namespace\f64(($l3 + 728) & 0xFFFFFFFF);
B146:
$l5 = (namespace\__loadI64($l3 + 712));
if ((($l5 === 0))) { goto B218; }
if (((((F1128::run((namespace\__loadI32($l3 + 704)), $l5)) & 1) === 0))) { goto B218; }
$t56 = namespace\__loadI32($l0 + 2192);
$t57 = namespace\__loadI64($l0 + 2200);
$t58 = namespace\__loadI64($l0 + 2208);
F1115::run($t56, $t57, $t58);
namespace\__storeI64($l0 + 2208, (namespace\__loadI64($l3 + 720)));
namespace\__storeI64($l0 + 2200, (namespace\__loadI64($l3 + 712)));
namespace\__storeI64($l0 + 2192, (namespace\__loadI64($l3 + 704)));
$l4 = ($l0 + 2096) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2112)) === 0))) { goto B238; }
namespace\f80((namespace\__loadI6432U($l4)));
B238:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 696)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l3 + 688)));
namespace\__storeI64($l4, (namespace\__loadI64($l3 + 680)));
namespace\__storeI3216($l0 + 3101, 0);
if ((($l8 === 1))) { goto B217; }
F1145::run(($l3 + 528) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF, $l2);
namespace\f315($l10, $l8, $l9);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
$l1 = ((($l3 + 528) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B258; }
namespace\f80((namespace\__loadI6432U($l4)));
B258:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 544)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l3 + 536)));
namespace\__storeI64($l4, (namespace\__loadI64($l3 + 528)));
$t75 = namespace\__loadI32($l0 + 2120);
$t76 = namespace\__loadI64($l0 + 2128);
$t77 = namespace\__loadI64($l0 + 2136);
F1115::run($t75, $t76, $t77);
namespace\__storeI64($l0 + 2136, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 2128, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0 + 2120, (namespace\__loadI64($l1)));
goto B216;
B218:
if ((((namespace\__loadI64($l3 + 696)) === 0))) { goto B283; }
namespace\f80((namespace\__loadI6432U($l3 + 680)));
B283:
$t84 = namespace\__loadI32($l3 + 704);
$t85 = namespace\__loadI64($l3 + 720);
F1115::run($t84, $l5, $t85);
goto B144;
B217:
namespace\f315($l10, 1, $l9);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B297; }
namespace\f80((namespace\__loadI6432U($l4)));
B297:
namespace\__zero24($l4);
$t89 = namespace\__loadI32($l0 + 2120);
$t90 = namespace\__loadI64($l0 + 2128);
$t91 = namespace\__loadI64($l0 + 2136);
F1115::run($t89, $t90, $t91);
namespace\__zero24($l0 + 2120);
B216:
$t92 = namespace\__loadI32($l0 + 2144);
$t93 = namespace\__loadI64($l0 + 2152);
$t94 = namespace\__loadI64($l0 + 2160);
F1115::run($t92, $t93, $t94);
namespace\__zero24($l0 + 2144);
$l4 = 1;
goto B51;
B145:
$l15 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B332; }
if ((((namespace\__loadI328U($l1)) !== $l7))) { goto B331; }
$l15 = $l5;
B332:
namespace\f67(($l3 + 32) & 0xFFFFFFFF, ($l3 + 728) & 0xFFFFFFFF, $l11, $l15);
namespace\__storeI64($l3 + 672, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 664, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 656, (namespace\__loadI64($l3 + 32)));
F1129::run(($l3 + 624) & 0xFFFFFFFF, ($l3 + 656) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 672)) < 1))) { goto B348; }
namespace\f64(($l3 + 656) & 0xFFFFFFFF);
B348:
if ((((namespace\__loadI328U($l3 + 624)) === 0))) { goto B328; }
$l4 = (namespace\f69(($l3 + 704) & 0xFFFFFFFF, 24, 219832361));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l12)));
$t109 = namespace\__loadI32($l3 + 728);
$t110 = namespace\__loadI64($l3 + 744);
$l1 = (int)((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$l4 = (((((($t110 < -6917529027641081856)) ? (($l3 + 728) & 0xFFFFFFFF) : $t109) + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l15 + $l1) ? $v64 : namespace\__add64($l15, $l1));
$l5 = ((($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l11))) { goto B141; }
$l1 = (namespace\__loadI328U($l4));
if ((($l1 > 32))) { goto B375; }
if (((((((namespace\__shru64(4294981120, $l1)) & 0xFFFFFFFF)) & 1) === 0))) { goto B375; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B375:
break;
}
if ((($l1 === 34))) { goto B142; }
if ((($l1 === 39))) { goto B142; }
if ((($l1 === 91))) { goto B142; }
$l15 = ((($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l11;
$l1 = 0;
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B399; }
$l5 = $l15;
goto B143;
B399:
$l7 = (namespace\__loadI328U($l4));
if ((($l7 !== 40))) { goto B408; }
$l7 = ($l1 + 1) & 0xFFFFFFFF;
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < ($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1)))) { goto B407; }
$l1 = $l7;
goto B405;
B408:
if ((($l7 !== 41))) { goto B419; }
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(0)))) { goto B406; }
B419:
if (($l1)) { goto B405; }
if ((($l7 > 32))) { goto B427; }
if (((((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1)) { goto B143; }
B427:
if ((($l7 === 34))) { goto B143; }
if ((($l7 === 39))) { goto B143; }
$l1 = 0;
if ((($l7 === 91))) { goto B143; }
goto B405;
B407:
namespace\f45(109916180, 254);
namespace\__trap();
B406:
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
B405:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B331:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B328:
if ((((namespace\__loadI64($l3 + 696)) === 0))) { goto B457; }
namespace\f80((namespace\__loadI6432U($l3 + 680)));
B457:
$t133 = namespace\__loadI32($l3 + 704);
$t134 = namespace\__loadI64($l3 + 712);
$t135 = namespace\__loadI64($l3 + 720);
F1115::run($t133, $t134, $t135);
if ((((namespace\__loadI64($l3 + 744)) < 1))) { goto B144; }
namespace\f64(($l3 + 728) & 0xFFFFFFFF);
B144:
namespace\f315($l10, $l8, $l9);
goto B94;
B143:
namespace\f67(($l3 + 8) & 0xFFFFFFFF, ($l3 + 728) & 0xFFFFFFFF, $l11, $l5);
namespace\__storeI64($l3 + 616, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l3 + 608, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 600, (namespace\__loadI64($l3 + 8)));
F1116::run(($l3 + 576) & 0xFFFFFFFF, ($l3 + 600) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI64($l3 + 616)) < 1))) { goto B484; }
namespace\f64(($l3 + 600) & 0xFFFFFFFF);
B484:
if ((((namespace\__loadI64($l3 + 584)) === 0))) { goto B490; }
$l4 = (namespace\__loadI32($l3 + 576));
namespace\__copy($__bloodpdfEngineM, ($l3 + 224) & 0xFFFFFFFF, $l4, 64);
if ((((namespace\__loadI64($l3 + 592)) === 0))) { goto B497; }
namespace\f80($l4);
B497:
$t148 = F247::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361);
namespace\__copy($__bloodpdfEngineM, $t148, ($l3 + 224) & 0xFFFFFFFF, 64);
continue 1;
B490:
if ((((namespace\__loadI64($l3 + 592)) === 0))) { goto B507; }
namespace\f80((namespace\__loadI6432U($l3 + 576)));
B507:
$l4 = (F1649::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361));
namespace\__fill($__bloodpdfEngineM, $l4, 0, 64);
namespace\__storeI3216($l4 + 54, 257);
$t153 = namespace\__loadI64($l3 + 688);
namespace\__storeI64($l3 + 688, (\is_int($v64 = $t153 + 1) ? $v64 : namespace\__add64($t153, 1)));
continue 1;
B142:
$l5 = $l11;
B141:
$l4 = (F1649::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361));
namespace\__fill($__bloodpdfEngineM, $l4, 0, 64);
namespace\__storeI3216($l4 + 54, 257);
$t155 = namespace\__loadI64($l3 + 688);
namespace\__storeI64($l3 + 688, (\is_int($v64 = $t155 + 1) ? $v64 : namespace\__add64($t155, 1)));
continue 1;
B140:
$l5 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B112:
namespace\f48(109916180, 40);
namespace\__trap();
B95:
F1062::run(($l3 + 504) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l3 + 792)) < 1))) { goto B540; }
namespace\f64(($l3 + 776) & 0xFFFFFFFF);
B540:
$l4 = (namespace\__loadI32($l3 + 504));
$l5 = (namespace\__loadI64($l3 + 512));
if ((($l5 === 2))) { goto B93; }
$t161 = namespace\__loadI64($l3 + 520);
namespace\f315($l4, $l5, $t161);
B94:
$l4 = 0;
goto B51;
B93:
namespace\f65(($l3 + 152) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l3 + 168));
namespace\__storeI64($l3 + 496, $l11);
namespace\__storeI64($l3 + 488, (namespace\__loadI64($l3 + 160)));
namespace\__storeI64($l3 + 480, (namespace\__loadI64($l3 + 152)));
namespace\f65(($l3 + 128) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l3 + 144));
namespace\__storeI64($l3 + 472, $l8);
namespace\__storeI64($l3 + 464, (namespace\__loadI64($l3 + 136)));
namespace\__storeI64($l3 + 456, (namespace\__loadI64($l3 + 128)));
$t168 = namespace\__loadI64($l3 + 520);
namespace\f315($l4, 2, $t168);
F284::run(($l3 + 104) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 120));
namespace\__storeI64($l3 + 448, $l5);
$l9 = (namespace\__loadI64($l3 + 112));
namespace\__storeI64($l3 + 440, $l9);
namespace\__storeI32($l3 + 436, (namespace\__loadI32($l3 + 108)));
$l4 = (namespace\__loadI32($l3 + 104));
namespace\__storeI32($l3 + 432, $l4);
F284::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l3 + 96));
namespace\__storeI64($l3 + 424, $l6);
$l15 = (namespace\__loadI64($l3 + 88));
namespace\__storeI64($l3 + 416, $l15);
namespace\__storeI32($l3 + 412, (namespace\__loadI32($l3 + 84)));
$l1 = (namespace\__loadI32($l3 + 80));
namespace\__storeI32($l3 + 408, $l1);
$l7 = (int)(($l5 < -6917529027641081856));
$l9 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $l9;
if ((($l9 !== 7))) { goto B601; }
if (((namespace\f21(($l7) ? (($l3 + 432) & 0xFFFFFFFF) : $l4, 1059980, 7)))) { goto B601; }
$l14 = 1;
goto B600;
B601:
$l14 = 1;
if (((namespace\f66(($l3 + 432) & 0xFFFFFFFF, 1228832)) & 1)) { goto B600; }
$l14 = (namespace\f66(($l3 + 432) & 0xFFFFFFFF, 1228904));
B600:
$l7 = (int)(($l6 < -6917529027641081856));
$l15 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $l15;
if ((($l15 !== 7))) { goto B620; }
$l13 = 1;
if ((((namespace\f21(($l7) ? (($l3 + 408) & 0xFFFFFFFF) : $l1, 1059980, 7)) === 0))) { goto B619; }
B620:
$l13 = 1;
if (((namespace\f66(($l3 + 408) & 0xFFFFFFFF, 1228832)) & 1)) { goto B619; }
$l13 = (namespace\f66(($l3 + 408) & 0xFFFFFFFF, 1228904));
B619:
if (((($l14 & 1) === 0))) { goto B640; }
if ((($l5 < 1))) { goto B639; }
namespace\f64(($l3 + 432) & 0xFFFFFFFF);
goto B639;
B640:
$l7 = 0;
if ((($l9 !== 4))) { goto B649; }
$l7 = (int)(((namespace\f21((($l5 < -6917529027641081856)) ? (($l3 + 432) & 0xFFFFFFFF) : $l4, 1058549, 4)) === 0));
B649:
if ((($l5 < 1))) { goto B655; }
namespace\f64(($l3 + 432) & 0xFFFFFFFF);
B655:
if ((($l7 === 0))) { goto B638; }
B639:
if ((($l11 < 1))) { goto B663; }
namespace\f64(($l3 + 480) & 0xFFFFFFFF);
B663:
namespace\__fill($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, 0, 48);
goto B637;
B638:
F1145::run(($l3 + 360) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF, $l2);
if ((($l11 <= 0))) { goto B637; }
namespace\f64(($l3 + 480) & 0xFFFFFFFF);
B637:
if (((($l13 & 1) === 0))) { goto B679; }
if ((($l6 < 1))) { goto B678; }
namespace\f64(($l3 + 408) & 0xFFFFFFFF);
goto B678;
B679:
$l4 = 0;
if ((($l15 !== 4))) { goto B688; }
$l4 = (int)(((namespace\f21((($l6 < -6917529027641081856)) ? (($l3 + 408) & 0xFFFFFFFF) : $l1, 1058549, 4)) === 0));
B688:
if ((($l6 < 1))) { goto B694; }
namespace\f64(($l3 + 408) & 0xFFFFFFFF);
B694:
if ((($l4 === 0))) { goto B677; }
B678:
if ((($l8 < 1))) { goto B702; }
namespace\f64(($l3 + 456) & 0xFFFFFFFF);
B702:
namespace\__fill($__bloodpdfEngineM, ($l3 + 312) & 0xFFFFFFFF, 0, 48);
goto B676;
B677:
F1145::run(($l3 + 312) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF, $l2);
if ((($l8 <= 0))) { goto B676; }
namespace\f64(($l3 + 456) & 0xFFFFFFFF);
B676:
$l4 = ($l0 + 2096) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2112)) === 0))) { goto B716; }
namespace\f80((namespace\__loadI6432U($l4)));
B716:
$l1 = ((($l3 + 312) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l7 = ((($l3 + 360) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l14 = $l14 & 1;
$l13 = $l13 & 1;
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 376)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l3 + 368)));
namespace\__storeI64($l4, (namespace\__loadI64($l3 + 360)));
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B734; }
namespace\f80((namespace\__loadI6432U($l4)));
B734:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 328)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l3 + 320)));
namespace\__storeI64($l4, (namespace\__loadI64($l3 + 312)));
$t217 = namespace\__loadI32($l0 + 2144);
$t218 = namespace\__loadI64($l0 + 2152);
$t219 = namespace\__loadI64($l0 + 2160);
F1115::run($t217, $t218, $t219);
namespace\__storeI64($l0 + 2160, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l0 + 2152, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l0 + 2144, (namespace\__loadI64($l7)));
$t223 = namespace\__loadI32($l0 + 2120);
$t224 = namespace\__loadI64($l0 + 2128);
$t225 = namespace\__loadI64($l0 + 2136);
F1115::run($t223, $t224, $t225);
namespace\__storeI328($l0 + 3102, $l14);
namespace\__storeI328($l0 + 3101, $l13);
namespace\__storeI64($l0 + 2136, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 2128, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0 + 2120, (namespace\__loadI64($l1)));
$t229 = namespace\__loadI32($l0 + 2192);
$t230 = namespace\__loadI64($l0 + 2200);
$t231 = namespace\__loadI64($l0 + 2208);
F1115::run($t229, $t230, $t231);
namespace\__zero24($l0 + 2192);
$l4 = 1;
B51:
$__bloodpdfEngineG0 = ($l3 + 800) & 0xFFFFFFFF;
return $l4;
}
}
