<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1780 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\f65(($l6 + 480) & 0xFFFFFFFF, $l0);
$l7 = (namespace\__loadI64($l6 + 496));
namespace\__storeI64($l6 + 736, $l7);
namespace\__storeI64($l6 + 728, (namespace\__loadI64($l6 + 488)));
namespace\__storeI64($l6 + 720, (namespace\__loadI64($l6 + 480)));
F670::run(($l6 + 456) & 0xFFFFFFFF, ($l6 + 720) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 472));
$l9 = (namespace\__loadI64($l6 + 464));
$l0 = (namespace\__loadI32($l6 + 460));
$l10 = (namespace\__loadI32($l6 + 456));
if ((($l7 < 1))) { goto B31; }
namespace\f64(($l6 + 720) & 0xFFFFFFFF);
B31:
namespace\__storeI64($l6 + 888, $l8);
namespace\__storeI64($l6 + 880, $l9);
namespace\__storeI32($l6 + 876, $l0);
namespace\__storeI32($l6 + 872, $l10);
if (((((namespace\f66(($l6 + 872) & 0xFFFFFFFF, 1235688)) & 1) === 0))) { goto B42; }
if (((((namespace\f887(($l6 + 872) & 0xFFFFFFFF, 1244328)) & 1) === 0))) { goto B42; }
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$l9 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B41; }
namespace\f67(($l6 + 432) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 1, $l9);
namespace\__storeI64($l6 + 712, (namespace\__loadI64($l6 + 448)));
namespace\__storeI64($l6 + 704, (namespace\__loadI64($l6 + 440)));
namespace\__storeI64($l6 + 696, (namespace\__loadI64($l6 + 432)));
namespace\f65(($l6 + 408) & 0xFFFFFFFF, ($l6 + 696) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 424));
$l9 = (namespace\__loadI64($l6 + 416));
$l0 = (namespace\__loadI32($l6 + 412));
$l10 = (namespace\__loadI32($l6 + 408));
if ((((namespace\__loadI64($l6 + 712)) < 1))) { goto B69; }
namespace\f64(($l6 + 696) & 0xFFFFFFFF);
B69:
if ((((namespace\__loadI64($l6 + 888)) < 1))) { goto B75; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
B75:
namespace\__storeI64($l6 + 888, $l8);
namespace\__storeI64($l6 + 880, $l9);
namespace\__storeI32($l6 + 876, $l0);
namespace\__storeI32($l6 + 872, $l10);
B42:
$l7 = ((($l8 >> 56) & 255)) & 31;
if (((((($l8 < -6917529027641081856)) ? $l7 : $l9) !== 0))) { goto B86; }
$l0 = 0;
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
goto B40;
B86:
if (($l4 & 1)) { goto B98; }
if (((namespace\f383(1225176, ($l6 + 872) & 0xFFFFFFFF)) & 1)) { goto B97; }
$l8 = (namespace\__loadI64($l6 + 888));
$l7 = ((($l8 >> 56) & 255)) & 31;
$l9 = (namespace\__loadI64($l6 + 880));
B98:
$l0 = (int)(($l8 < -6917529027641081856));
$l9 = ($l0) ? $l7 : $l9;
if ((($l9 !== 10))) { goto B96; }
$t32 = namespace\__loadI32($l6 + 872);
if (((namespace\f21(($l0) ? (($l6 + 872) & 0xFFFFFFFF) : $t32, 1058171, 10)))) { goto B96; }
$l0 = 0;
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
goto B40;
B97:
$l0 = 1;
if ((((namespace\__loadI64($l6 + 888)) < 1))) { goto B40; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
goto B40;
B96:
$l7 = 0;
namespace\__zero24($l6 + 848);
namespace\__storeI64($l6 + 824, 0);
namespace\__storeI64($l6 + 832, 0);
namespace\__storeI64($l6 + 840, 0);
$l0 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B152; }
$t39 = namespace\__loadI32($l6 + 872);
$l11 = (((namespace\__loadI64($l6 + 888)) < -6917529027641081856)) ? (($l6 + 872) & 0xFFFFFFFF) : $t39;
$l10 = (namespace\__loadI328U((($l11 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l10 !== 40))) { goto B155; }
$l10 = ($l0 + 1) & 0xFFFFFFFF;
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < ($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0)))) { goto B151; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l0 = $l10;
continue 1;
B155:
if ((($l10 !== 41))) { goto B170; }
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(1)))) { goto B170; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
continue 1;
B170:
if (($l0)) { goto B179; }
$t47 = ($l10 + 4294967236) & 0xFFFFFFFF;
if ($t47 === 0) { goto B185; } elseif ($t47 === 1) { goto B182; } elseif ($t47 === 2) { goto B186; } else { goto B179; }
B186:
$l12 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B184; }
if ((((namespace\__loadI328U((($l11 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 61))) { goto B184; }
namespace\f67(($l6 + 32) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l6 + 688, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l6 + 680, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 672, (namespace\__loadI64($l6 + 32)));
namespace\f65(($l6 + 8) & 0xFFFFFFFF, ($l6 + 672) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l6 + 24));
$l12 = (namespace\__loadI64($l6 + 16));
$l10 = (namespace\__loadI32($l6 + 12));
$l11 = (namespace\__loadI32($l6 + 8));
if ((((namespace\__loadI64($l6 + 688)) < 1))) { goto B212; }
namespace\f64(($l6 + 672) & 0xFFFFFFFF);
B212:
$l0 = (namespace\f74(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l12);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l11);
namespace\__storeI328((namespace\f74(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909)), 1);
goto B143;
B185:
$l12 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B183; }
if ((((namespace\__loadI328U((($l11 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 61))) { goto B183; }
namespace\f67(($l6 + 128) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l6 + 144)));
namespace\__storeI64($l6 + 656, (namespace\__loadI64($l6 + 136)));
namespace\__storeI64($l6 + 648, (namespace\__loadI64($l6 + 128)));
namespace\f65(($l6 + 104) & 0xFFFFFFFF, ($l6 + 648) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l6 + 120));
$l12 = (namespace\__loadI64($l6 + 112));
$l10 = (namespace\__loadI32($l6 + 108));
$l11 = (namespace\__loadI32($l6 + 104));
if ((((namespace\__loadI64($l6 + 664)) < 1))) { goto B250; }
namespace\f64(($l6 + 648) & 0xFFFFFFFF);
B250:
$l0 = (namespace\f74(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l12);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l11);
namespace\__storeI328((namespace\f74(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909)), 2);
goto B143;
B184:
namespace\f67(($l6 + 80) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l6 + 640, (namespace\__loadI64($l6 + 96)));
namespace\__storeI64($l6 + 632, (namespace\__loadI64($l6 + 88)));
namespace\__storeI64($l6 + 624, (namespace\__loadI64($l6 + 80)));
namespace\f65(($l6 + 56) & 0xFFFFFFFF, ($l6 + 624) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 72));
$l7 = (namespace\__loadI64($l6 + 64));
$l10 = (namespace\__loadI32($l6 + 60));
$l11 = (namespace\__loadI32($l6 + 56));
if ((((namespace\__loadI64($l6 + 640)) < 1))) { goto B282; }
namespace\f64(($l6 + 624) & 0xFFFFFFFF);
B282:
$l0 = (namespace\f74(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909));
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l11);
namespace\__storeI328((namespace\f74(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909)), 3);
$l0 = 0;
$l7 = $l12;
$l8 = $l12;
continue 1;
B183:
namespace\f67(($l6 + 176) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l6 + 616, (namespace\__loadI64($l6 + 192)));
namespace\__storeI64($l6 + 608, (namespace\__loadI64($l6 + 184)));
namespace\__storeI64($l6 + 600, (namespace\__loadI64($l6 + 176)));
namespace\f65(($l6 + 152) & 0xFFFFFFFF, ($l6 + 600) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 168));
$l7 = (namespace\__loadI64($l6 + 160));
$l10 = (namespace\__loadI32($l6 + 156));
$l11 = (namespace\__loadI32($l6 + 152));
if ((((namespace\__loadI64($l6 + 616)) < 1))) { goto B317; }
namespace\f64(($l6 + 600) & 0xFFFFFFFF);
B317:
$l0 = (namespace\f74(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909));
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l11);
namespace\__storeI328((namespace\f74(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909)), 4);
$l0 = 0;
$l7 = $l12;
$l8 = $l12;
continue 1;
B182:
namespace\f67(($l6 + 224) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l6 + 592, (namespace\__loadI64($l6 + 240)));
namespace\__storeI64($l6 + 584, (namespace\__loadI64($l6 + 232)));
namespace\__storeI64($l6 + 576, (namespace\__loadI64($l6 + 224)));
namespace\f65(($l6 + 200) & 0xFFFFFFFF, ($l6 + 576) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l6 + 216));
$l12 = (namespace\__loadI64($l6 + 208));
$l10 = (namespace\__loadI32($l6 + 204));
$l11 = (namespace\__loadI32($l6 + 200));
if ((((namespace\__loadI64($l6 + 592)) < 1))) { goto B352; }
namespace\f64(($l6 + 576) & 0xFFFFFFFF);
B352:
$l0 = (namespace\f74(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l12);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l11);
namespace\__storeI328((namespace\f74(($l6 + 824) & 0xFFFFFFFF, 1, 1638833909)), 5);
$l7 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
goto B142;
B179:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B152:
$l8 = (namespace\__loadI64($l6 + 832));
if ((($l8 === 0))) { goto B385; }
namespace\f67(($l6 + 384) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, $l9);
namespace\__storeI64($l6 + 568, (namespace\__loadI64($l6 + 400)));
namespace\__storeI64($l6 + 560, (namespace\__loadI64($l6 + 392)));
namespace\__storeI64($l6 + 552, (namespace\__loadI64($l6 + 384)));
if ((((namespace\__loadI64($l6 + 888)) < 1))) { goto B397; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
B397:
namespace\f65(($l6 + 360) & 0xFFFFFFFF, ($l6 + 552) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l6 + 376));
$l7 = (namespace\__loadI64($l6 + 368));
$l10 = (namespace\__loadI32($l6 + 364));
$l11 = (namespace\__loadI32($l6 + 360));
if ((((namespace\__loadI64($l6 + 568)) < 1))) { goto B412; }
namespace\f64(($l6 + 552) & 0xFFFFFFFF);
B412:
$l0 = (namespace\f74(($l6 + 848) & 0xFFFFFFFF, 24, 1638833909));
namespace\__storeI64($l0 + 16, $l9);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l11);
$l9 = (namespace\__loadI64($l6 + 856));
if ((($l8 !== 1))) { goto B381; }
if ((($l9 !== 2))) { goto B381; }
$l0 = (namespace\__loadI32($l6 + 848));
F1781::run(($l6 + 744) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l5);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B382; }
$l10 = (namespace\__loadI328U($l6 + 760));
$l13 = (namespace\__loadF64($l6 + 752));
F1781::run(($l6 + 744) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$t131 = namespace\__loadI64($l6 + 864);
namespace\f344($l0, 2, $t131);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B383; }
if ((((namespace\__loadI328U($l6 + 760)) ^ $l10) & 1)) { goto B384; }
$l0 = 0;
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B40; }
namespace\f85((namespace\__loadI6432U($l6 + 824)));
goto B40;
B385:
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B457; }
namespace\f85((namespace\__loadI6432U($l6 + 824)));
B457:
$t142 = namespace\__loadI32($l6 + 848);
$t143 = namespace\__loadI64($l6 + 856);
$t144 = namespace\__loadI64($l6 + 864);
namespace\f344($t142, $t143, $t144);
F1075::run(($l6 + 344) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 1240840);
if (((((int)(((namespace\__loadI64($l6 + 344)) === 0))) === 0))) { goto B380; }
$l7 = (namespace\__loadI64($l6 + 352));
namespace\f67(($l6 + 320) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 0, $l7);
namespace\__storeI64($l6 + 544, (namespace\__loadI64($l6 + 336)));
namespace\__storeI64($l6 + 536, (namespace\__loadI64($l6 + 328)));
namespace\__storeI64($l6 + 528, (namespace\__loadI64($l6 + 320)));
namespace\f65(($l6 + 296) & 0xFFFFFFFF, ($l6 + 528) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 312));
$l9 = (namespace\__loadI64($l6 + 304));
$l10 = (namespace\__loadI32($l6 + 300));
$l0 = (namespace\__loadI32($l6 + 296));
if ((((namespace\__loadI64($l6 + 544)) < 1))) { goto B490; }
namespace\f64(($l6 + 528) & 0xFFFFFFFF);
B490:
namespace\__storeI64($l6 + 816, $l8);
namespace\__storeI64($l6 + 808, $l9);
namespace\__storeI32($l6 + 804, $l10);
namespace\__storeI32($l6 + 800, $l0);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l7 === 0))) { goto B150; }
$l12 = (namespace\__loadI64($l6 + 888));
$t159 = namespace\__loadI64($l6 + 880);
namespace\f67(($l6 + 272) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, $l7, (($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t159);
namespace\__storeI64($l6 + 520, (namespace\__loadI64($l6 + 288)));
namespace\__storeI64($l6 + 512, (namespace\__loadI64($l6 + 280)));
namespace\__storeI64($l6 + 504, (namespace\__loadI64($l6 + 272)));
if ((((namespace\__loadI64($l6 + 888)) < 1))) { goto B513; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
B513:
namespace\f65(($l6 + 248) & 0xFFFFFFFF, ($l6 + 504) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l6 + 264));
$l12 = (namespace\__loadI64($l6 + 256));
$l10 = (namespace\__loadI32($l6 + 252));
$l11 = (namespace\__loadI32($l6 + 248));
if ((((namespace\__loadI64($l6 + 520)) < 1))) { goto B528; }
namespace\f64(($l6 + 504) & 0xFFFFFFFF);
B528:
namespace\__storeI64($l6 + 792, $l7);
namespace\__storeI64($l6 + 784, $l12);
namespace\__storeI32($l6 + 780, $l10);
namespace\__storeI32($l6 + 776, $l11);
$t172 = (namespace\f63(1225152, ($l6 + 800) & 0xFFFFFFFF));
if ($t172 === 0) { goto B379; } elseif ($t172 === 1) { goto B378; } elseif ($t172 === 2) { goto B377; } elseif ($t172 === 3) { goto B376; } elseif ($t172 === 4) { goto B375; } elseif ($t172 === 5) { goto B374; } elseif ($t172 === 6) { goto B373; } elseif ($t172 === 7) { goto B372; } elseif ($t172 === 8) { goto B379; } elseif ($t172 === 9) { goto B378; } elseif ($t172 === 10) { goto B377; } elseif ($t172 === 11) { goto B376; } elseif ($t172 === 12) { goto B375; } elseif ($t172 === 13) { goto B374; } else { goto B146; }
B384:
$l1 = (namespace\__loadF64($l6 + 752));
$l10 = (namespace\__loadI32($l6 + 824));
$l0 = (namespace\__loadI328U($l10));
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B548; }
namespace\f85($l10);
B548:
$l0 = (F1782::run($l13, $l0, $l1));
goto B40;
B383:
$l0 = 0;
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B40; }
namespace\f85((namespace\__loadI6432U($l6 + 824)));
goto B40;
B382:
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B566; }
namespace\f85((namespace\__loadI6432U($l6 + 824)));
B566:
$t185 = namespace\__loadI64($l6 + 864);
namespace\f344($l0, 2, $t185);
$l0 = 0;
goto B40;
B381:
if ((($l8 !== 2))) { goto B581; }
if ((($l9 !== 3))) { goto B580; }
$l4 = 1;
$l0 = (namespace\__loadI32($l6 + 824));
$l11 = (namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF)));
$l10 = (namespace\__loadI328U($l0));
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B593; }
namespace\f85($l0);
B593:
$t193 = ($l10 + 4294967294) & 0xFFFFFFFF;
if ($t193 === 0) { goto B579; } elseif ($t193 === 1) { goto B578; } elseif ($t193 === 2) { goto B579; } else { goto B578; }
B581:
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B602; }
namespace\f85((namespace\__loadI6432U($l6 + 824)));
B602:
$t197 = namespace\__loadI32($l6 + 848);
$t198 = namespace\__loadI64($l6 + 864);
namespace\f344($t197, $l9, $t198);
$l0 = 0;
goto B40;
B580:
if ((((namespace\__loadI64($l6 + 840)) === 0))) { goto B615; }
namespace\f85((namespace\__loadI6432U($l6 + 824)));
B615:
$t202 = namespace\__loadI32($l6 + 848);
$t203 = namespace\__loadI64($l6 + 864);
namespace\f344($t202, $l9, $t203);
$l0 = 0;
goto B40;
B579:
$l4 = (int)((((($l11 + 4294967294) & 0xFFFFFFFF) & 253) !== 0));
B578:
if ((((((int)((($l10 & 253) !== 1))) | ((int)((($l11 & 253) !== 1)))) !== 1))) { goto B630; }
if ((($l4 === 0))) { goto B630; }
$t206 = namespace\__loadI32($l6 + 848);
$t207 = namespace\__loadI64($l6 + 864);
namespace\f344($t206, 3, $t207);
$l0 = 0;
goto B40;
B630:
$l0 = (namespace\__loadI32($l6 + 848));
F1781::run(($l6 + 744) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l5);
if ((((namespace\__loadI328U($l6 + 744)) === 1))) { goto B144; }
$t211 = namespace\__loadI64($l6 + 864);
namespace\f344($l0, 3, $t211);
$l0 = 0;
goto B40;
B380:
if (((($l4 & 1) === 0))) { goto B658; }
$l10 = 0;
$l8 = (namespace\__loadI64($l6 + 888));
$t214 = namespace\__loadI64($l6 + 880);
$l0 = (int)(($l8 < -6917529027641081856));
$l9 = namespace\__add64((($l0) ? (((($l8 >> 56) & 255)) & 31) : $t214), -5);
if ((((6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B653; }
$t216 = namespace\__loadI32($l6 + 872);
$l0 = ($l0) ? (($l6 + 872) & 0xFFFFFFFF) : $t216;
$t217 = ($l9 & 0xFFFFFFFF);
if ($t217 === 0) { goto B671; } elseif ($t217 === 1) { goto B655; } elseif ($t217 === 2) { goto B653; } elseif ($t217 === 3) { goto B653; } elseif ($t217 === 4) { goto B653; } elseif ($t217 === 5) { goto B654; } elseif ($t217 === 6) { goto B657; } else { goto B671; }
B671:
if ((((namespace\f21($l0, 1056482, 5)) === 0))) { goto B656; }
goto B653;
B658:
$l0 = 0;
if ((((namespace\__loadI64($l6 + 888)) < 1))) { goto B40; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
goto B40;
B657:
if (((namespace\f21($l0, 1057147, 11)))) { goto B653; }
B656:
if ((($l8 < 1))) { goto B691; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
B691:
$l0 = (int)(($l1 > (0.0)));
goto B40;
B655:
if (((namespace\f21($l0, 1051721, 6)))) { goto B653; }
if ((($l8 < 1))) { goto B702; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
B702:
$l0 = 0;
if (((((int)(($l2 > (0.0)))) === 0))) { goto B40; }
if (((($l5 & 1) === 0))) { goto B40; }
goto B652;
B654:
$l10 = (int)(((namespace\f21($l0, 1057116, 10)) === 0));
B653:
if ((($l8 < 1))) { goto B717; }
namespace\f64(($l6 + 872) & 0xFFFFFFFF);
B717:
$l0 = 0;
if (((($l5 & 1) === 0))) { goto B40; }
if ((((((int)(($l2 > (0.0)))) & $l10) === 0))) { goto B40; }
B652:
$l0 = 1;
goto B40;
B379:
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B146; }
if ((((namespace\__loadI328U($l6 + 768)) !== 1))) { goto B146; }
$l2 = (namespace\__loadF64($l6 + 752));
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B740; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B740:
if ((($l8 < 1))) { goto B746; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B746:
$l0 = (int)(($l1 >= ($l2 + (-0.01))));
goto B40;
B378:
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B146; }
if ((((namespace\__loadI328U($l6 + 768)) !== 1))) { goto B146; }
$l2 = (namespace\__loadF64($l6 + 752));
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B763; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B763:
if ((($l8 < 1))) { goto B769; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B769:
$l0 = (int)(($l1 <= ($l2 + (0.01))));
goto B40;
B377:
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B146; }
if ((((namespace\__loadI328U($l6 + 768)) !== 1))) { goto B146; }
$l2 = (namespace\__loadF64($l6 + 752));
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B786; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B786:
if ((($l8 < 1))) { goto B792; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B792:
$l0 = (int)(((\abs(($l1 - $l2))) < (0.5)));
goto B40;
B376:
if (($l5 & 1)) { goto B800; }
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B803; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B803:
$l0 = 0;
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
goto B40;
B800:
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B146; }
if ((((namespace\__loadI328U($l6 + 768)) !== 1))) { goto B146; }
$l1 = (namespace\__loadF64($l6 + 752));
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B824; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B824:
if ((($l8 < 1))) { goto B830; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B830:
$l0 = (int)(($l2 >= ($l1 + (-0.01))));
goto B40;
B375:
if (($l5 & 1)) { goto B838; }
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B841; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B841:
$l0 = 0;
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
goto B40;
B838:
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B146; }
if ((((namespace\__loadI328U($l6 + 768)) !== 1))) { goto B146; }
$l1 = (namespace\__loadF64($l6 + 752));
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B862; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B862:
if ((($l8 < 1))) { goto B868; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B868:
$l0 = (int)(($l2 <= ($l1 + (0.01))));
goto B40;
B374:
if (($l5 & 1)) { goto B876; }
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B879; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B879:
$l0 = 0;
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
goto B40;
B876:
F1079::run(($l6 + 744) & 0xFFFFFFFF, ($l6 + 776) & 0xFFFFFFFF, $l3, 12.0, $l1, $l2);
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B146; }
if ((((namespace\__loadI328U($l6 + 768)) !== 1))) { goto B146; }
$l1 = (namespace\__loadF64($l6 + 752));
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B900; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B900:
if ((($l8 < 1))) { goto B906; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B906:
$l0 = (int)(((\abs(($l2 - $l1))) < (0.5)));
goto B40;
B373:
if (((($l4 & 1) === 0))) { goto B147; }
if (((($l5 & 1) === 0))) { goto B145; }
goto B147;
B372:
if ((($l8 < 1))) { goto B920; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B920:
$l0 = 0;
$l8 = (namespace\__loadI64($l6 + 792));
$t298 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l8 < -6917529027641081856));
if ((((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t298) === 5))) { goto B149; }
goto B148;
B151:
namespace\f45(819416954, 78);
namespace\__trap();
B150:
namespace\f45(819416954, 512);
namespace\__trap();
B149:
$t300 = namespace\__loadI32($l6 + 776);
$l0 = (int)(((namespace\f21(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t300, 1051663, 5)) === 0));
B148:
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B147:
$l7 = (namespace\__loadI64($l6 + 792));
$t304 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l7 < -6917529027641081856));
$l12 = namespace\__add64((($l10) ? (((($l7 >> 56) & 255)) & 31) : $t304), -8);
if ((((1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B146; }
$t306 = namespace\__loadI32($l6 + 776);
$l10 = ($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t306;
$t307 = ($l12 & 0xFFFFFFFF);
if ($t307 === 0) { goto B958; } elseif ($t307 === 1) { goto B959; } else { goto B958; }
B959:
if (((namespace\f21($l10, 1058036, 9)))) { goto B146; }
if ((($l7 < 1))) { goto B966; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B966:
if ((($l8 < 1))) { goto B971; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B971:
$l0 = (int)(($l1 > $l2));
goto B40;
B958:
if ((((namespace\__loadI64($l10)) !== 8388342925162082160))) { goto B146; }
if ((($l7 < 1))) { goto B982; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B982:
if ((($l8 < 1))) { goto B987; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B987:
$l0 = (int)(($l2 >= $l1));
goto B40;
B146:
$l10 = 0;
$l7 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$l9 = (\is_int($v64 = $l7 + -5) ? $v64 : namespace\__add64($l7, -5));
if ((!((11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B997; }
if ((($l7 !== 22))) { goto B996; }
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1054489, 22)))) { goto B996; }
if ((($l8 < 1))) { goto B1007; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B1007:
$l0 = 0;
$l8 = (namespace\__loadI64($l6 + 792));
$t322 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l8 < -6917529027641081856));
if ((((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t322) !== 13))) { goto B1013; }
$t324 = namespace\__loadI32($l6 + 776);
$l0 = (int)(((namespace\f21(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t324, 1059085, 13)) === 0));
B1013:
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B997:
$t327 = ($l9 & 0xFFFFFFFF);
if ($t327 === 0) { goto B1033; } elseif ($t327 === 1) { goto B996; } elseif ($t327 === 2) { goto B1036; } elseif ($t327 === 3) { goto B996; } elseif ($t327 === 4) { goto B1034; } elseif ($t327 === 5) { goto B996; } elseif ($t327 === 6) { goto B1031; } elseif ($t327 === 7) { goto B996; } elseif ($t327 === 8) { goto B1035; } elseif ($t327 === 9) { goto B996; } elseif ($t327 === 10) { goto B996; } elseif ($t327 === 11) { goto B1029; } else { goto B1033; }
B1036:
if ((((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1053537, 7)) === 0))) { goto B1030; }
goto B996;
B1035:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1052549, 13)))) { goto B996; }
if ((($l8 < 1))) { goto B1048; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B1048:
$l0 = 0;
$l8 = (namespace\__loadI64($l6 + 792));
$t334 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l8 < -6917529027641081856));
if ((((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t334) !== 4))) { goto B1054; }
$t336 = namespace\__loadI32($l6 + 776);
$l0 = (int)(((namespace\__loadI32((($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t336))) === 1701736302));
B1054:
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B1034:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1053498, 9)))) { goto B996; }
goto B1032;
B1033:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1053502, 5)))) { goto B996; }
B1032:
if ((($l8 < 1))) { goto B1079; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B1079:
$l0 = 0;
$l8 = (namespace\__loadI64($l6 + 792));
$t345 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l8 < -6917529027641081856));
if ((((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t345) !== 5))) { goto B1085; }
$t347 = namespace\__loadI32($l6 + 776);
$l0 = (int)(((namespace\f21(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t347, 1053502, 5)) === 0));
B1085:
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B1031:
$l0 = (($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0;
if ((((namespace\f21($l0, 1053533, 11)) === 0))) { goto B1030; }
$l10 = (int)(((namespace\f21($l0, 1050614, 11)) === 0));
goto B996;
B1030:
if ((($l8 < 1))) { goto B1109; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B1109:
$l0 = 0;
$l8 = (namespace\__loadI64($l6 + 792));
$t355 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l8 < -6917529027641081856));
if ((((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t355) !== 4))) { goto B1115; }
$t357 = namespace\__loadI32($l6 + 776);
$l0 = (int)(((namespace\__loadI32((($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t357))) === 1701734758));
B1115:
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B1029:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 800) & 0xFFFFFFFF) : $l0, 1050640, 16)))) { goto B996; }
if ((($l8 < 1))) { goto B1134; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B1134:
$l0 = 0;
$l8 = (namespace\__loadI64($l6 + 792));
$t364 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l8 < -6917529027641081856));
if ((((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t364) !== 13))) { goto B1140; }
$t366 = namespace\__loadI32($l6 + 776);
$l0 = (int)(((namespace\f21(($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t366, 1059085, 13)) === 0));
B1140:
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B996:
if ((($l8 < 1))) { goto B1156; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
B1156:
if ((($l10 === 0))) { goto B1161; }
$l0 = 0;
$l8 = (namespace\__loadI64($l6 + 792));
$t372 = namespace\__loadI64($l6 + 784);
$l10 = (int)(($l8 < -6917529027641081856));
if ((((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t372) !== 4))) { goto B1165; }
$t374 = namespace\__loadI32($l6 + 776);
$l0 = (int)(((namespace\__loadI32((($l10) ? (($l6 + 776) & 0xFFFFFFFF) : $t374))) === 1650946675));
B1165:
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B1161:
$l0 = 0;
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B40; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
goto B40;
B145:
if ((((namespace\__loadI64($l6 + 792)) < 1))) { goto B1188; }
namespace\f64(($l6 + 776) & 0xFFFFFFFF);
B1188:
$l0 = 0;
if ((($l8 < 1))) { goto B40; }
namespace\f64(($l6 + 800) & 0xFFFFFFFF);
goto B40;
B144:
$l4 = (namespace\__loadI328U($l6 + 760));
$l13 = (namespace\__loadF64($l6 + 752));
F1781::run(($l6 + 744) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
if ((((namespace\__loadI328U($l6 + 744)) === 1))) { goto B1205; }
$t386 = namespace\__loadI64($l6 + 864);
namespace\f344($l0, 3, $t386);
$l0 = 0;
goto B40;
B1205:
$l14 = (namespace\__loadI328U($l6 + 760));
$l15 = (namespace\__loadF64($l6 + 752));
F1781::run(($l6 + 744) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$t389 = namespace\__loadI64($l6 + 864);
namespace\f344($l0, 3, $t389);
$l0 = 0;
if ((((namespace\__loadI328U($l6 + 744)) !== 1))) { goto B40; }
if (($l4 & 1)) { goto B40; }
if (((($l14 & 1) === 0))) { goto B40; }
if (((namespace\__loadI328U($l6 + 760)) & 1)) { goto B40; }
$l1 = (namespace\__loadF64($l6 + 752));
if (((((F1782::run($l13, $l10, $l15)) & 1) === 0))) { goto B40; }
$l0 = (F1782::run($l15, $l11, $l1));
goto B40;
B143:
$l7 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
B142:
$l0 = 0;
$l8 = $l7;
continue 1;
}
B41:
namespace\f45(819416954, 19);
namespace\__trap();
B40:
$__bloodpdfEngineG0 = ($l6 + 896) & 0xFFFFFFFF;
return $l0;
}
}
