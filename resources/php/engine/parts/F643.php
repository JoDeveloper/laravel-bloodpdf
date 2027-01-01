<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F643 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 400) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 416));
namespace\__storeI64($l2 + 1040, $l3);
namespace\__storeI64($l2 + 1032, (namespace\__loadI64($l2 + 408)));
namespace\__storeI64($l2 + 1024, (namespace\__loadI64($l2 + 400)));
F640::run(($l2 + 376) & 0xFFFFFFFF, ($l2 + 1024) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 392));
$l5 = (namespace\__loadI64($l2 + 384));
$l6 = (namespace\__loadI32($l2 + 380));
$l7 = (namespace\__loadI32($l2 + 376));
if ((($l3 < 1))) { goto B29; }
namespace\f64(($l2 + 1024) & 0xFFFFFFFF);
B29:
namespace\__storeI32($l2 + 1244, $l6);
namespace\__storeI32($l2 + 1240, $l7);
namespace\__storeI64($l2 + 1256, $l4);
namespace\__storeI64($l2 + 1248, $l5);
$l8 = ((($l4 >> 56) & 255)) & 31;
if (((((($l4 < -6917529027641081856)) ? $l8 : $l5) !== 0))) { goto B39; }
if ((($l4 < 1))) { goto B43; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
B43:
namespace\__store24($l0 + 8, 0, 18, 1057525);
namespace\__storeI328($l0, 1);
goto B38;
B39:
$l3 = (namespace\__loadI64($l2 + 1256));
namespace\__storeI64($l2 + 1232, $l3);
namespace\__storeI64($l2 + 1224, (namespace\__loadI64($l2 + 1248)));
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 1240)));
if ((($l3 > 0))) { goto B63; }
if ((($l3 !== -5764607523034234880))) { goto B62; }
B63:
namespace\f73(($l2 + 1216) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 1256));
$l8 = ((($l4 >> 56) & 255)) & 31;
$l5 = (namespace\__loadI64($l2 + 1248));
B62:
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? $l8 : $l5;
if ((!((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B77; }
namespace\__storeI64($l2 + 888, $l3);
namespace\__storeI32($l2 + 884, 0);
namespace\__storeI64($l2 + 896, (($l4 === 0)) ? 0 : -5764607523034234880);
$t18 = namespace\__loadI32($l2 + 1240);
namespace\__storeI32($l2 + 880, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t18);
namespace\f521(($l2 + 352) & 0xFFFFFFFF, ($l2 + 880) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : namespace\__add64($l3, -2)), $l3, 1, 1305392637);
$l3 = (namespace\__loadI64($l2 + 368));
namespace\__storeI64($l2 + 872, $l3);
$l4 = (namespace\__loadI64($l2 + 360));
namespace\__storeI64($l2 + 864, $l4);
namespace\__storeI32($l2 + 860, (namespace\__loadI32($l2 + 356)));
$l6 = (namespace\__loadI32($l2 + 352));
namespace\__storeI32($l2 + 856, $l6);
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) === 2))) { goto B99; }
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
goto B77;
B99:
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
if ((((namespace\__loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 856) & 0xFFFFFFFF) : $l6))) !== 28013))) { goto B77; }
namespace\__storeI32($l2 + 836, 0);
namespace\__storeI64($l2 + 848, (($l4 === 0)) ? 0 : -5764607523034234880);
$t30 = namespace\__loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l2 + 832, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t30);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
namespace\__storeI64($l2 + 840, $l4);
namespace\f521(($l2 + 40) & 0xFFFFFFFF, ($l2 + 832) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2)), 1, 1305392637);
namespace\__storeI64($l2 + 1016, (namespace\__loadI64($l2 + 56)));
namespace\__storeI64($l2 + 1008, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l2 + 1000, (namespace\__loadI64($l2 + 40)));
namespace\f65(($l2 + 16) & 0xFFFFFFFF, ($l2 + 1000) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 1208, $l5);
namespace\__storeI64($l2 + 1200, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l2 + 1192, (namespace\__loadI64($l2 + 16)));
if ((((namespace\__loadI64($l2 + 1256)) < 1))) { goto B137; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
B137:
$l4 = (namespace\__loadI64($l2 + 1208));
namespace\__storeI64($l2 + 824, $l4);
namespace\__storeI64($l2 + 816, (namespace\__loadI64($l2 + 1200)));
namespace\__storeI64($l2 + 808, (namespace\__loadI64($l2 + 1192)));
if ((($l4 > 0))) { goto B151; }
if ((($l4 !== -5764607523034234880))) { goto B150; }
B151:
namespace\f73(($l2 + 808) & 0xFFFFFFFF);
B150:
if ((($l5 < 1))) { goto B159; }
namespace\f64(($l2 + 1192) & 0xFFFFFFFF);
B159:
if ((((namespace\__loadI64($l2 + 1232)) < 1))) { goto B164; }
namespace\f64(($l2 + 1216) & 0xFFFFFFFF);
B164:
namespace\__storeI64($l2 + 1232, (namespace\__loadI64($l2 + 824)));
namespace\__storeI64($l2 + 1224, (namespace\__loadI64($l2 + 816)));
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 808)));
$l9 = 2.834645669291339;
goto B76;
B77:
$l3 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((!((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B179; }
namespace\__storeI64($l2 + 792, $l3);
namespace\__storeI32($l2 + 788, 0);
namespace\__storeI64($l2 + 800, (($l4 === 0)) ? 0 : -5764607523034234880);
$t51 = namespace\__loadI32($l2 + 1240);
namespace\__storeI32($l2 + 784, (($l4 < -6917529027641081856)) ? (($l2 + 1240) & 0xFFFFFFFF) : $t51);
namespace\f521(($l2 + 328) & 0xFFFFFFFF, ($l2 + 784) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : namespace\__add64($l3, -2)), $l3, 1, 1305392637);
$l4 = (namespace\__loadI64($l2 + 344));
namespace\__storeI64($l2 + 776, $l4);
$l5 = (namespace\__loadI64($l2 + 336));
namespace\__storeI64($l2 + 768, $l5);
namespace\__storeI32($l2 + 764, (namespace\__loadI32($l2 + 332)));
$l6 = (namespace\__loadI32($l2 + 328));
namespace\__storeI32($l2 + 760, $l6);
$l7 = (int)(($l4 < -6917529027641081856));
if ((((($l7) ? (((($l4 >> 56) & 255)) & 31) : $l5) === 2))) { goto B200; }
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
goto B179;
B200:
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
if ((((namespace\__loadI3216U((($l7) ? (($l2 + 760) & 0xFFFFFFFF) : $l6))) !== 28003))) { goto B179; }
namespace\__storeI32($l2 + 740, 0);
namespace\__storeI64($l2 + 752, (($l4 === 0)) ? 0 : -5764607523034234880);
$t63 = namespace\__loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l2 + 736, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t63);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
namespace\__storeI64($l2 + 744, $l4);
namespace\f521(($l2 + 88) & 0xFFFFFFFF, ($l2 + 736) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2)), 1, 1305392637);
namespace\__storeI64($l2 + 992, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l2 + 984, (namespace\__loadI64($l2 + 96)));
namespace\__storeI64($l2 + 976, (namespace\__loadI64($l2 + 88)));
namespace\f65(($l2 + 64) & 0xFFFFFFFF, ($l2 + 976) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 80));
namespace\__storeI64($l2 + 1184, $l5);
namespace\__storeI64($l2 + 1176, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l2 + 1168, (namespace\__loadI64($l2 + 64)));
if ((((namespace\__loadI64($l2 + 1256)) < 1))) { goto B239; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
B239:
$l4 = (namespace\__loadI64($l2 + 1184));
namespace\__storeI64($l2 + 728, $l4);
namespace\__storeI64($l2 + 720, (namespace\__loadI64($l2 + 1176)));
namespace\__storeI64($l2 + 712, (namespace\__loadI64($l2 + 1168)));
if ((($l4 > 0))) { goto B253; }
if ((($l4 !== -5764607523034234880))) { goto B252; }
B253:
namespace\f73(($l2 + 712) & 0xFFFFFFFF);
B252:
if ((($l5 < 1))) { goto B261; }
namespace\f64(($l2 + 1168) & 0xFFFFFFFF);
B261:
if ((((namespace\__loadI64($l2 + 1232)) < 1))) { goto B266; }
namespace\f64(($l2 + 1216) & 0xFFFFFFFF);
B266:
namespace\__storeI64($l2 + 1232, (namespace\__loadI64($l2 + 728)));
namespace\__storeI64($l2 + 1224, (namespace\__loadI64($l2 + 720)));
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 712)));
$l9 = 28.346456692913385;
goto B76;
B179:
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((!((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B281; }
namespace\__storeI64($l2 + 696, $l3);
namespace\__storeI32($l2 + 692, 0);
namespace\__storeI64($l2 + 704, (($l4 === 0)) ? 0 : -5764607523034234880);
$t84 = namespace\__loadI32($l2 + 1240);
namespace\__storeI32($l2 + 688, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t84);
namespace\f521(($l2 + 304) & 0xFFFFFFFF, ($l2 + 688) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : namespace\__add64($l3, -2)), $l3, 1, 1305392637);
$l6 = (namespace\__loadI32($l2 + 304));
namespace\__storeI32($l2 + 664, $l6);
$l3 = (namespace\__loadI64($l2 + 320));
$t87 = namespace\__loadI64($l2 + 312);
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t87) === 2))) { goto B295; }
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
goto B281;
B295:
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
if ((((namespace\__loadI3216U(((($l3 < -6917529027641081856)) ? (($l2 + 664) & 0xFFFFFFFF) : $l6))) !== 28265))) { goto B281; }
namespace\__storeI32($l2 + 644, 0);
namespace\__storeI64($l2 + 656, (($l4 === 0)) ? 0 : -5764607523034234880);
$t95 = namespace\__loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l2 + 640, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t95);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
namespace\__storeI64($l2 + 648, $l4);
namespace\f521(($l2 + 136) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2)), 1, 1305392637);
namespace\__storeI64($l2 + 968, (namespace\__loadI64($l2 + 152)));
namespace\__storeI64($l2 + 960, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l2 + 952, (namespace\__loadI64($l2 + 136)));
namespace\f65(($l2 + 112) & 0xFFFFFFFF, ($l2 + 952) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 128));
namespace\__storeI64($l2 + 1160, $l5);
namespace\__storeI64($l2 + 1152, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l2 + 1144, (namespace\__loadI64($l2 + 112)));
if ((((namespace\__loadI64($l2 + 1256)) < 1))) { goto B336; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
B336:
$l4 = (namespace\__loadI64($l2 + 1160));
namespace\__storeI64($l2 + 632, $l4);
namespace\__storeI64($l2 + 624, (namespace\__loadI64($l2 + 1152)));
namespace\__storeI64($l2 + 616, (namespace\__loadI64($l2 + 1144)));
if ((($l4 > 0))) { goto B350; }
if ((($l4 !== -5764607523034234880))) { goto B349; }
B350:
namespace\f73(($l2 + 616) & 0xFFFFFFFF);
B349:
if ((($l5 < 1))) { goto B358; }
namespace\f64(($l2 + 1144) & 0xFFFFFFFF);
B358:
if ((((namespace\__loadI64($l2 + 1232)) < 1))) { goto B363; }
namespace\f64(($l2 + 1216) & 0xFFFFFFFF);
B363:
namespace\__storeI64($l2 + 1232, (namespace\__loadI64($l2 + 632)));
namespace\__storeI64($l2 + 1224, (namespace\__loadI64($l2 + 624)));
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 616)));
$l9 = 72.0;
goto B76;
B281:
$l3 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((!((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B378; }
namespace\__storeI64($l2 + 600, $l3);
namespace\__storeI32($l2 + 596, 0);
namespace\__storeI64($l2 + 608, (($l4 === 0)) ? 0 : -5764607523034234880);
$t116 = namespace\__loadI32($l2 + 1240);
namespace\__storeI32($l2 + 592, (($l4 < -6917529027641081856)) ? (($l2 + 1240) & 0xFFFFFFFF) : $t116);
namespace\f521(($l2 + 280) & 0xFFFFFFFF, ($l2 + 592) & 0xFFFFFFFF, (\is_int($v64 = $l3 + -2) ? $v64 : namespace\__add64($l3, -2)), $l3, 1, 1305392637);
$l6 = (namespace\__loadI32($l2 + 280));
namespace\__storeI32($l2 + 568, $l6);
$l4 = (namespace\__loadI64($l2 + 296));
$t119 = namespace\__loadI64($l2 + 288);
$l7 = (int)(($l4 < -6917529027641081856));
if ((((($l7) ? (((($l4 >> 56) & 255)) & 31) : $t119) === 2))) { goto B391; }
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
goto B378;
B391:
$l4 = (namespace\__loadI64($l2 + 1256));
$l5 = (namespace\__loadI64($l2 + 1248));
if ((((namespace\__loadI3216U((($l7) ? (($l2 + 568) & 0xFFFFFFFF) : $l6))) !== 29808))) { goto B378; }
namespace\__storeI32($l2 + 548, 0);
namespace\__storeI64($l2 + 560, (($l4 === 0)) ? 0 : -5764607523034234880);
$t127 = namespace\__loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l2 + 544, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t127);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
namespace\__storeI64($l2 + 552, $l4);
namespace\f521(($l2 + 184) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2)), 1, 1305392637);
namespace\__storeI64($l2 + 944, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l2 + 936, (namespace\__loadI64($l2 + 192)));
namespace\__storeI64($l2 + 928, (namespace\__loadI64($l2 + 184)));
namespace\f65(($l2 + 160) & 0xFFFFFFFF, ($l2 + 928) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 176));
namespace\__storeI64($l2 + 1136, $l5);
namespace\__storeI64($l2 + 1128, (namespace\__loadI64($l2 + 168)));
namespace\__storeI64($l2 + 1120, (namespace\__loadI64($l2 + 160)));
if ((((namespace\__loadI64($l2 + 1256)) < 1))) { goto B433; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
B433:
$l4 = (namespace\__loadI64($l2 + 1136));
namespace\__storeI64($l2 + 536, $l4);
namespace\__storeI64($l2 + 528, (namespace\__loadI64($l2 + 1128)));
namespace\__storeI64($l2 + 520, (namespace\__loadI64($l2 + 1120)));
if ((($l4 > 0))) { goto B447; }
if ((($l4 !== -5764607523034234880))) { goto B446; }
B447:
namespace\f73(($l2 + 520) & 0xFFFFFFFF);
B446:
if ((($l5 < 1))) { goto B455; }
namespace\f64(($l2 + 1120) & 0xFFFFFFFF);
B455:
if ((((namespace\__loadI64($l2 + 1232)) < 1))) { goto B460; }
namespace\f64(($l2 + 1216) & 0xFFFFFFFF);
B460:
namespace\__storeI64($l2 + 1232, (namespace\__loadI64($l2 + 536)));
namespace\__storeI64($l2 + 1224, (namespace\__loadI64($l2 + 528)));
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 520)));
$l9 = 1.0;
goto B76;
B378:
$l6 = (int)(($l4 < -6917529027641081856));
$l5 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((!((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B476; }
namespace\__storeI64($l2 + 504, $l5);
namespace\__storeI32($l2 + 500, 0);
namespace\__storeI64($l2 + 512, (($l4 === 0)) ? 0 : -5764607523034234880);
$t148 = namespace\__loadI32($l2 + 1240);
namespace\__storeI32($l2 + 496, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t148);
namespace\f521(($l2 + 256) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF, (\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2)), $l5, 1, 1305392637);
$l6 = (namespace\__loadI32($l2 + 256));
namespace\__storeI32($l2 + 472, $l6);
$l4 = (namespace\__loadI64($l2 + 272));
$t151 = namespace\__loadI64($l2 + 264);
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t151) !== 2))) { goto B475; }
if ((((namespace\__loadI3216U(((($l4 < -6917529027641081856)) ? (($l2 + 472) & 0xFFFFFFFF) : $l6))) !== 30832))) { goto B475; }
namespace\__storeI32($l2 + 452, 0);
$l4 = (namespace\__loadI64($l2 + 1256));
namespace\__storeI64($l2 + 464, (($l4 === 0)) ? 0 : -5764607523034234880);
$t156 = namespace\__loadI32($l2 + 1240);
$l6 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l2 + 448, ($l6) ? (($l2 + 1240) & 0xFFFFFFFF) : $t156);
$t157 = namespace\__loadI64($l2 + 1248);
$l4 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $t157;
namespace\__storeI64($l2 + 456, $l4);
namespace\f521(($l2 + 232) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2)), 1, 1305392637);
namespace\__storeI64($l2 + 920, (namespace\__loadI64($l2 + 248)));
namespace\__storeI64($l2 + 912, (namespace\__loadI64($l2 + 240)));
namespace\__storeI64($l2 + 904, (namespace\__loadI64($l2 + 232)));
namespace\f65(($l2 + 208) & 0xFFFFFFFF, ($l2 + 904) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 224));
namespace\__storeI64($l2 + 1112, $l5);
namespace\__storeI64($l2 + 1104, (namespace\__loadI64($l2 + 216)));
namespace\__storeI64($l2 + 1096, (namespace\__loadI64($l2 + 208)));
if ((((namespace\__loadI64($l2 + 1256)) < 1))) { goto B523; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
B523:
$l4 = (namespace\__loadI64($l2 + 1112));
namespace\__storeI64($l2 + 440, $l4);
namespace\__storeI64($l2 + 432, (namespace\__loadI64($l2 + 1104)));
namespace\__storeI64($l2 + 424, (namespace\__loadI64($l2 + 1096)));
if ((($l4 > 0))) { goto B537; }
if ((($l4 !== -5764607523034234880))) { goto B536; }
B537:
namespace\f73(($l2 + 424) & 0xFFFFFFFF);
B536:
if ((($l5 < 1))) { goto B545; }
namespace\f64(($l2 + 1096) & 0xFFFFFFFF);
B545:
if ((((namespace\__loadI64($l2 + 1232)) < 1))) { goto B550; }
namespace\f64(($l2 + 1216) & 0xFFFFFFFF);
B550:
namespace\__storeI64($l2 + 1232, (namespace\__loadI64($l2 + 440)));
namespace\__storeI64($l2 + 1224, (namespace\__loadI64($l2 + 432)));
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 424)));
$l9 = 0.75;
goto B76;
B476:
$l9 = 1.0;
if ((($l4 < 1))) { goto B76; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
goto B76;
B475:
$l9 = 1.0;
if ((((namespace\__loadI64($l2 + 1256)) < 1))) { goto B76; }
namespace\f64(($l2 + 1240) & 0xFFFFFFFF);
B76:
$l6 = ($l0 + 8) & 0xFFFFFFFF;
F662::run($l2, ($l2 + 1216) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2)) !== 0))) { goto B580; }
$t182 = namespace\__loadI64($l2 + 8);
$l10 = \unpack('e', \pack('q', $t182))[1];
if ((((namespace\__loadI64($l2 + 1232)) < 1))) { goto B586; }
namespace\f64(($l2 + 1216) & 0xFFFFFFFF);
B586:
$l9 = $l9 * $l10;
if ((($l9 < (0.0)))) { goto B592; }
$l10 = \abs($l9);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l10))[1])))) { goto B592; }
if ((($l10 != (INF)))) { goto B579; }
B592:
namespace\__store24($l2 + 1048, 0, 22, 1090040);
namespace\f191($l1, ($l2 + 1048) & 0xFFFFFFFF);
namespace\f186(($l2 + 1048) & 0xFFFFFFFF, 1090074, 1, 1305392637);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l2 + 1064)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l2 + 1056)));
namespace\__storeI64($l6, (namespace\__loadI64($l2 + 1048)));
goto B38;
B580:
if ((((namespace\__loadI64($l2 + 1232)) < 1))) { goto B617; }
namespace\f64(($l2 + 1216) & 0xFFFFFFFF);
B617:
namespace\__store24($l2 + 1072, 0, 22, 1090040);
namespace\f191($l1, ($l2 + 1072) & 0xFFFFFFFF);
namespace\f186(($l2 + 1072) & 0xFFFFFFFF, 1090074, 1, 1305392637);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l2 + 1088)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l2 + 1080)));
namespace\__storeI64($l6, (namespace\__loadI64($l2 + 1072)));
goto B38;
B579:
namespace\__storeF64($l0 + 8, $l9);
namespace\__storeI328($l0, 0);
B38:
$__bloodpdfEngineG0 = ($l2 + 1264) & 0xFFFFFFFF;
}
}
