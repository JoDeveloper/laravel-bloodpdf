<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F697 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 5408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
$l16 = 0;
$t0 = namespace\__loadI64($l2 + 264);
$l17 = (namespace\__loadI32($l1 + 84));
if ((!(($l17 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B19; }
$l16 = (namespace\__loadI328U((((namespace\__loadI32($l2 + 256)) + ((($l17 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
B19:
$t5 = namespace\__loadI32($l1 + 92);
F428::run(($l15 + 1584) & 0xFFFFFFFF, $l7, $l8, $l2, $l3, $l4, $l5, $l16, $t5);
namespace\__storeI328($l15 + 5084, 1);
$l16 = (namespace\__loadI328U($l8 + 301));
namespace\__storeI328($l15 + 5085, $l16);
namespace\__storeI64($l15 + 5024, (namespace\__loadI64($l6 + 2816)));
$t8 = namespace\f69(($l15 + 4664) & 0xFFFFFFFF, 2856, 997549367);
namespace\__copy($__bloodpdfEngineM, $t8, $l6, 2856);
$l18 = (namespace\__loadI64($l9 + 8));
if ((($l18 === 0))) { goto B40; }
$l19 = (namespace\__loadI64($l15 + 4840));
$l20 = (\is_int($v64 = $l19 + $l18) ? $v64 : namespace\__add64($l19, $l18));
$l21 = (namespace\__loadI64($l15 + 4848));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B45; }
$t14 = namespace\__loadI6432U($l15 + 4832);
$l22 = $l21 << (1 & 63);
namespace\f73($l15, $t14, $l19, $l21, 240, (($l21 === 0)) ? $l20 : (((($l22 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l22), 0, 1164100693);
namespace\__storeI32($l15 + 4836, 0);
namespace\__storeI64($l15 + 4848, (namespace\__loadI64($l15 + 16)));
namespace\__storeI6432($l15 + 4832, (namespace\__loadI64($l15)));
B45:
$l6 = ($l15 + 4832) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l9 + 16));
$l20 = $l18;
$l5 = (namespace\__loadI32($l9));
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B69; }
namespace\__copy($__bloodpdfEngineM, ($l15 + 1352) & 0xFFFFFFFF, $l9, 232);
if ((($l21 !== 0))) { goto B75; }
F432::run(($l15 + 1352) & 0xFFFFFFFF);
B75:
$l2 = (namespace\f249($l6, 240, 997549367));
namespace\__storeI328($l2, 1);
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l15 + 1352) & 0xFFFFFFFF, 232);
$t22 = namespace\__loadI64($l15 + 4840);
namespace\__storeI64($l15 + 4840, (\is_int($v64 = $t22 + 1) ? $v64 : namespace\__add64($t22, 1)));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l9 = ($l9 + 232) & 0xFFFFFFFF;
continue 1;
}
B69:
$l20 = (namespace\__loadI64(0 + 1299352));
$l19 = $l20 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1)))) | ($l20 & -4294967296));
F433::run($l5, ($l5) ? ((($l21 === 0)) ? $l18 : 0) : $l18, $l21);
namespace\__storeI6432(0 + 1299352, $l20);
goto B39;
B40:
$t24 = namespace\__loadI32($l9);
$t25 = namespace\__loadI64($l9 + 8);
$t26 = namespace\__loadI64($l9 + 16);
F433::run($t24, $t25, $t26);
B39:
$t27 = namespace\__loadI32($l15 + 4880);
$t28 = namespace\__loadI64($l15 + 4888);
$t29 = namespace\__loadI64($l15 + 4896);
F430::run($t27, $t28, $t29);
namespace\__storeI64($l15 + 4896, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l15 + 4888, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l15 + 4880, (namespace\__loadI64($l10)));
$l9 = ($l15 + 4144) & 0xFFFFFFFF;
F381::run($l9);
namespace\__copy($__bloodpdfEngineM, $l9, $l13, 152);
F431::run(($l15 + 1584) & 0xFFFFFFFF, $l1, $l14, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B118; }
F431::run(($l15 + 1584) & 0xFFFFFFFF, $l11, $l14, 1);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l11 = ($l11 + 112) & 0xFFFFFFFF;
continue 1;
}
B118:
namespace\__zero24($l15 + 5088);
if ((((namespace\__loadI64($l15 + 4280)) === 0))) { goto B135; }
if ((((namespace\__loadI64($l15 + 4456)) === 0))) { goto B134; }
$l11 = (namespace\__loadI32($l15 + 4448));
$l23 = (namespace\__loadF64($l11 + 864));
if ((($l23 == (1.0)))) { goto B144; }
if ((($l23 > (0.0)))) { goto B143; }
B144:
$l23 = (namespace\__loadF64($l11 + 824));
goto B142;
B143:
$l23 = (\ceil((((namespace\__fdiv((namespace\__loadF64($l11 + 840)), $l23)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
B142:
$t44 = namespace\__loadF64($l11 + 856);
F2434::run($l1, $l23, $t44, ($l15 + 1584) & 0xFFFFFFFF, $l14, ($l15 + 5088) & 0xFFFFFFFF);
$l2 = (namespace\__loadI32($l15 + 5088));
$l11 = ($l2 + 96) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l15 + 3928));
$l20 = (namespace\__loadI64($l15 + 3936));
$l21 = (namespace\__loadI64($l15 + 5096));
$l12 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B173; }
$l9 = (namespace\__loadI32($l11));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B178; }
if ((((namespace\__loadI32((($l14 + ((($l9 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84)) !== 4294967295))) { goto B135; }
B178:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l11 = ($l11 + 192) & 0xFFFFFFFF;
continue 1;
}
B173:
$t54 = namespace\__loadI64($l15 + 5104);
F1210::run($l2, $l21, $t54);
namespace\__zero24($l15 + 5088);
B135:
namespace\__storeI64($l15 + 1344, (namespace\__loadI64($l15 + 5104)));
namespace\__storeI64($l15 + 1336, (namespace\__loadI64($l15 + 5096)));
namespace\__storeI64($l15 + 1328, (namespace\__loadI64($l15 + 5088)));
F92::run(($l15 + 456) & 0xFFFFFFFF, $l16);
$l11 = (namespace\__loadI328U($l8 + 297));
if ((($l11 === 0))) { goto B205; }
namespace\__zero24($l15 + 376);
namespace\__storeI64($l15 + 404, 0);
namespace\__storeI32($l15 + 400, 1098293);
namespace\__storeI64($l15 + 412, 0);
namespace\__storeI32($l15 + 420, 0);
namespace\__storeI64($l15 + 428, 0);
namespace\__storeI32($l15 + 424, 1098293);
namespace\__storeI64($l15 + 436, 0);
namespace\__storeI32($l15 + 444, 0);
namespace\__storeI328($l15 + 448, $l11);
F98::run(($l15 + 456) & 0xFFFFFFFF, ($l15 + 376) & 0xFFFFFFFF);
B205:
$t60 = namespace\f69(($l15 + 4688) & 0xFFFFFFFF, 872, 997549367);
namespace\__copy($__bloodpdfEngineM, $t60, ($l15 + 456) & 0xFFFFFFFF, 872);
$t61 = namespace\__loadI32($l15 + 3168);
$t62 = namespace\__loadI64($l15 + 3176);
$t63 = namespace\__loadI32($l15 + 3904);
$l18 = (namespace\__loadI64($l15 + 3912));
$t65 = namespace\__loadI32($l15 + 4424);
$l12 = (namespace\__loadI64($l15 + 4432));
$l24 = (F438::run($l1, $t61, $t62, $t63, $l18, (($l12 === 0)) ? 1299584 : $t65, $l12));
$l2 = ($l15 + 5376) & 0xFFFFFFFF;
$l6 = ($l15 + 5344) & 0xFFFFFFFF;
$l10 = ($l15 + 5312) & 0xFFFFFFFF;
$l8 = ($l15 + 5280) & 0xFFFFFFFF;
$l16 = ($l15 + 5248) & 0xFFFFFFFF;
$l13 = ($l15 + 5216) & 0xFFFFFFFF;
$l5 = ($l15 + 5184) & 0xFFFFFFFF;
$l4 = ($l15 + 5152) & 0xFFFFFFFF;
$l3 = ((($l15 + 5088) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l17 = ($l15 + 3776) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l7 + 32));
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l21))) { goto B250; }
$l11 = ($l20 & 0xFFFFFFFF);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l9 = ((namespace\__loadI32($l7 + 24)) + ((($l11 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64((($l9 + 680) & 0xFFFFFFFF)));
$t72 = namespace\__loadI64((($l9 + 672) & 0xFFFFFFFF));
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t72) !== 0))) { goto B257; }
if (((namespace\__loadI328U($l9 + 901)))) { goto B257; }
if (((namespace\__loadI328U($l9 + 912)))) { goto B257; }
if ((((namespace\__loadI328U($l9 + 911)) !== 1))) { continue 1; }
B257:
namespace\__storeI64($l3, (namespace\__loadI64($l9 + 352)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l9 + 360)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l9 + 368)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l9 + 376)));
namespace\__storeI64($l4, (namespace\__loadI64($l9 + 384)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l9 + 392)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l9 + 400)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l9 + 408)));
namespace\__storeI64($l15 + 5112, (namespace\__loadI64($l9 + 344)));
namespace\__storeI64($l15 + 5104, (namespace\__loadI64($l9 + 336)));
namespace\__storeI64($l15 + 5096, (namespace\__loadI64($l9 + 328)));
namespace\__storeI64($l15 + 5088, (namespace\__loadI64($l9 + 320)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l9 + 440)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l9 + 432)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l9 + 424)));
namespace\__storeI64($l5, (namespace\__loadI64($l9 + 416)));
namespace\__storeI64($l13 + 24, (namespace\__loadI64($l9 + 472)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l9 + 464)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l9 + 456)));
namespace\__storeI64($l13, (namespace\__loadI64($l9 + 448)));
namespace\__storeI64($l16 + 24, (namespace\__loadI64($l9 + 504)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l9 + 496)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l9 + 488)));
namespace\__storeI64($l16, (namespace\__loadI64($l9 + 480)));
namespace\__storeI64($l8 + 24, (namespace\__loadI64($l9 + 536)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l9 + 528)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l9 + 520)));
namespace\__storeI64($l8, (namespace\__loadI64($l9 + 512)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l9 + 568)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l9 + 560)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l9 + 552)));
namespace\__storeI64($l10, (namespace\__loadI64($l9 + 544)));
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l9 + 600)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l9 + 592)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l9 + 584)));
namespace\__storeI64($l6, (namespace\__loadI64($l9 + 576)));
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l9 + 632)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l9 + 624)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l9 + 616)));
namespace\__storeI64($l2, (namespace\__loadI64($l9 + 608)));
$l11 = ($l15 + 5088) & 0xFFFFFFFF;
$l12 = 11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
if ((($l12 === 0))) { goto B358; }
$l14 = (namespace\__loadI328U($l11));
$l11 = ($l11 + 32) & 0xFFFFFFFF;
if ((($l14 === 0))) { continue 1; }
goto B357;
}
B358:
if (((namespace\__loadI328U($l9 + 784)))) { goto B357; }
if (((namespace\__loadI328U($l9 + 800)))) { goto B357; }
if ((((namespace\__loadI328U($l9 + 902)) !== 2))) { goto B357; }
if (((namespace\__loadI328U($l9 + 903)))) { goto B357; }
if ((((namespace\__loadI328U($l9 + 905)) !== 2))) { goto B357; }
if (((namespace\__loadI328U($l9 + 906)))) { goto B357; }
if (((namespace\__loadI328U($l9 + 907)))) { goto B357; }
if (((namespace\__loadI328U($l9 + 908)))) { goto B357; }
if ((((namespace\__loadI328U($l9 + 909)) !== 1))) { continue 1; }
B357:
break;
}
namespace\__storeI328($l15 + 5076, 0);
goto B249;
B250:
namespace\__storeI328($l15 + 5076, 1);
F435::run(($l15 + 1584) & 0xFFFFFFFF, $l1);
$l18 = (namespace\__loadI64($l15 + 3912));
B249:
$l11 = (namespace\__loadI32($l1 + 88));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B133; }
$l11 = ((namespace\__loadI32($l15 + 3904)) + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l25 = (namespace\__loadF64($l11 + 64));
$l26 = (namespace\__loadF64($l11 + 32));
$l27 = (namespace\__loadF64($l11 + 24));
$l23 = (F436::run(($l15 + 1584) & 0xFFFFFFFF, $l1));
$t149 = F443::run(($l15 + 1584) & 0xFFFFFFFF);
F444::run(($l15 + 1584) & 0xFFFFFFFF, $l1, 0, $l23 + $t149);
$t150 = F443::run(($l15 + 1584) & 0xFFFFFFFF);
F445::run(($l15 + 1584) & 0xFFFFFFFF, $l1, 0, $l27, $l23 + $t150);
$t151 = namespace\__loadI32($l15 + 4424);
$l12 = (namespace\__loadI64($l15 + 4432));
F446::run(($l15 + 344) & 0xFFFFFFFF, $l1, $l17, (($l12 === 0)) ? 1299584 : $t151, $l12);
$l28 = (namespace\__loadF64($l1));
$l29 = (namespace\__loadF64($l15 + 360));
$l30 = (namespace\__loadF64($l15 + 344));
$l11 = 1;
$l9 = (namespace\__loadI32($l15 + 3168));
$l20 = (namespace\__loadI64($l15 + 3176));
$t158 = namespace\__loadI32($l15 + 3904);
$t159 = namespace\__loadI64($l15 + 3912);
$t160 = namespace\__loadI32($l15 + 4424);
$l12 = (namespace\__loadI64($l15 + 4432));
if (((F438::run($l1, $l9, $l20, $t158, $t159, (($l12 === 0)) ? 1299584 : $t160, $l12)) & 1)) { goto B439; }
$l11 = (namespace\__loadI32($l1 + 84));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B132; }
$l11 = (namespace\__loadI328U((($l9 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109));
B439:
if (((((int)(($l23 > (0.0)))) === 0))) { goto B459; }
if (((($l11 & 1) === 0))) { goto B459; }
$t169 = namespace\f440(($l15 + 1584) & 0xFFFFFFFF);
if (((((int)(($l23 <= $t169))) === 0))) { goto B459; }
$t171 = namespace\__loadF64($l15 + 4952);
namespace\__storeF64($l15 + 4952, $l23 + $t171);
B459:
$l12 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l1 + 32, 0);
$l20 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 40, 0);
$l21 = (namespace\__loadI64($l1 + 48));
namespace\__storeI64($l1 + 48, 0);
namespace\__zero24($l15 + 320);
namespace\__storeI64($l15 + 296, $l12);
namespace\__storeI64($l15 + 304, $l20);
namespace\__storeI64($l15 + 312, $l21);
F1209::run(($l15 + 24) & 0xFFFFFFFF, ($l15 + 1584) & 0xFFFFFFFF, $l1, $l27, 1);
$t175 = namespace\__loadI32($l1 + 32);
$t176 = namespace\__loadI64($l1 + 40);
$t177 = namespace\__loadI64($l1 + 48);
namespace\f442($t175, $t176, $t177);
$l9 = (namespace\__loadI328U($l15 + 5076));
$l14 = (namespace\__loadI328U($l15 + 292));
$t180 = namespace\f69(($l15 + 320) & 0xFFFFFFFF, 272, 997549367);
namespace\__copy($__bloodpdfEngineM, $t180, ($l15 + 24) & 0xFFFFFFFF, 272);
namespace\__copy($__bloodpdfEngineM, $l0, ($l15 + 1584) & 0xFFFFFFFF, 3504);
namespace\__storeI328($l0 + 3633, $l24 & 1);
$l11 = $l11 & 1;
namespace\__storeI328($l0 + 3632, $l11);
$l25 = $l26 + $l25;
namespace\__storeF64($l0 + 3592, $l25);
namespace\__storeF64($l0 + 3584, $l23);
namespace\__storeF64($l0 + 3576, $l27);
namespace\__storeI64($l0 + 3504, (namespace\__loadI64($l15 + 320)));
namespace\__storeI64($l0 + 3512, (namespace\__loadI64($l15 + 328)));
namespace\__storeI64($l0 + 3520, (namespace\__loadI64($l15 + 336)));
namespace\__storeI64($l0 + 3528, (namespace\__loadI64($l15 + 296)));
namespace\__storeI64($l0 + 3536, (namespace\__loadI64($l15 + 304)));
namespace\__storeI64($l0 + 3544, (namespace\__loadI64($l15 + 312)));
namespace\__storeF64($l0 + 3624, (namespace\__loadF64($l15 + 352)));
namespace\__storeF64($l0 + 3616, $l29);
namespace\__storeF64($l0 + 3608, $l30 - $l28);
namespace\__storeF64($l0 + 3600, ($l11) ? (($l9 & 1) ? (($l14 & 1) ? (0.0) : $l25) : (0.0)) : (0.0));
namespace\__storeI64($l0 + 3552, (namespace\__loadI64($l15 + 1328)));
namespace\__storeI64($l0 + 3560, (namespace\__loadI64($l15 + 1336)));
namespace\__storeI64($l0 + 3568, (namespace\__loadI64($l15 + 1344)));
$__bloodpdfEngineG0 = ($l15 + 5408) & 0xFFFFFFFF;
return;
B134:
namespace\f48(110526904, 27);
namespace\__trap();
B133:
namespace\f48(498774683, 127);
namespace\__trap();
B132:
namespace\f48(498774683, 197);
namespace\__trap();
}
}
