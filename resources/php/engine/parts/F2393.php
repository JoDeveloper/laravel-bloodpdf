<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2393 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l1 + 16));
$l6 = (($l5 >> 56) & 255);
$l7 = (namespace\__loadI64($l1 + 8));
if ((namespace\__ltu64(9, ((($l5 < -6917529027641081856)) ? ($l6 & 30) : $l7)))) { goto B11; }
$l8 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 232, $l8);
namespace\__storeI64($l4 + 224, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 216, (namespace\__loadI64($l1)));
if ((($l8 > 0))) { goto B27; }
if ((($l8 !== -5764607523034234880))) { goto B26; }
B27:
namespace\f73(($l4 + 216) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 232));
B26:
$l9 = (namespace\__loadI64($l4 + 224));
$l10 = (namespace\__loadI32($l4 + 220));
$l11 = (namespace\__loadI32($l4 + 216));
goto B10;
B11:
if (((($l3 & 255) === 0))) { goto B55; }
$l8 = 0;
$l9 = 6;
$l10 = 0;
$l11 = 1051920;
$t14 = (namespace\f63(1240960, $l1));
if ($t14 === 0) { goto B10; } elseif ($t14 === 1) { goto B66; } elseif ($t14 === 2) { goto B65; } elseif ($t14 === 3) { goto B64; } elseif ($t14 === 4) { goto B63; } elseif ($t14 === 5) { goto B62; } else { goto B55; }
B66:
$l9 = 5;
goto B45;
B65:
$l9 = 10;
goto B50;
B64:
$l9 = 10;
goto B48;
B63:
$l9 = 9;
goto B54;
B62:
$l9 = 9;
goto B52;
B55:
$l6 = (($l5 < -6917529027641081856)) ? ($l6 & 31) : $l7;
if (((($l6 ^ \PHP_INT_MIN) < (21 ^ \PHP_INT_MIN)))) { goto B86; }
if (((((namespace\f66($l1, 1241272)) & 1) === 0))) { goto B86; }
$t19 = (namespace\f63(1241488, $l1));
if ($t19 === 0) { goto B96; } elseif ($t19 === 1) { goto B95; } elseif ($t19 === 2) { goto B94; } elseif ($t19 === 3) { goto B93; } else { goto B86; }
B96:
$l1 = $l2 & 1;
$l9 = ($l1) ? 23 : 22;
$l11 = ($l1) ? 1052432 : 1052483;
goto B46;
B95:
$l1 = $l2 & 1;
$l9 = ($l1) ? 22 : 23;
$l11 = ($l1) ? 1052483 : 1052432;
goto B46;
B94:
$l1 = $l2 & 1;
$l9 = ($l1) ? 26 : 25;
$l11 = ($l1) ? 1052456 : 1052506;
goto B46;
B93:
$l1 = $l2 & 1;
$l9 = ($l1) ? 25 : 26;
$l11 = ($l1) ? 1052506 : 1052456;
goto B46;
B86:
if (((namespace\f343($l1, 1241200)) & 1)) { goto B121; }
if (((namespace\f343($l1, 1241296)) & 1)) { goto B121; }
$l8 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 208, $l8);
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l1)));
if ((($l8 > 0))) { goto B136; }
if ((($l8 !== -5764607523034234880))) { goto B135; }
B136:
namespace\f73(($l4 + 192) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 208));
B135:
$l9 = (namespace\__loadI64($l4 + 200));
$l10 = (namespace\__loadI32($l4 + 196));
$l11 = (namespace\__loadI32($l4 + 192));
goto B10;
B121:
$l8 = (\is_int($v64 = $l6 + -10) ? $v64 : namespace\__add64($l6, -10));
if ((((5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B47; }
$t34 = namespace\__loadI32($l1);
$l11 = (($l5 < -6917529027641081856)) ? $l1 : $t34;
$t35 = ($l8 & 0xFFFFFFFF);
if ($t35 === 0) { goto B160; } elseif ($t35 === 1) { goto B161; } elseif ($t35 === 2) { goto B47; } elseif ($t35 === 3) { goto B47; } elseif ($t35 === 4) { goto B51; } elseif ($t35 === 5) { goto B159; } else { goto B160; }
B161:
if (((namespace\f21($l11, 1057346, 11)))) { goto B47; }
$l8 = 0;
$l9 = 5;
$l10 = 0;
goto B45;
B160:
if (((namespace\f21($l11, 1057315, 10)))) { goto B47; }
$l8 = 0;
$l9 = 6;
$l10 = 0;
$l11 = 1051920;
goto B10;
B159:
$l8 = 0;
$l9 = 9;
$l10 = 0;
if (((namespace\f21($l11, 1057342, 15)))) { goto B53; }
B54:
$l11 = 1056644;
goto B10;
B53:
if (((namespace\f21($l11, 1057326, 15)))) { goto B47; }
B52:
$l11 = 1056567;
goto B10;
B51:
$l8 = 0;
$l9 = 10;
$l10 = 0;
if (((namespace\f21($l11, 1057311, 14)))) { goto B49; }
B50:
$l11 = 1051904;
goto B10;
B49:
if (((namespace\f21($l11, 1057296, 14)))) { goto B47; }
B48:
$l11 = 1051893;
goto B10;
B47:
$l8 = 7;
if (((((namespace\f66($l1, 1241416)) & 1) === 0))) { goto B219; }
$l11 = 1089052;
goto B218;
B219:
$l12 = 0;
if (((((namespace\f66($l1, 1241320)) & 1) === 0))) { goto B227; }
$l11 = 1089073;
$l8 = 8;
$l5 = 8;
goto B217;
B227:
if (((((namespace\f66($l1, 1241272)) & 1) === 0))) { goto B236; }
$l11 = 1089044;
goto B218;
B236:
if (((((namespace\f66($l1, 1241152)) & 1) === 0))) { goto B243; }
$l11 = 1097744;
$l5 = 0;
$l8 = 6;
goto B217;
B243:
$l8 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 184, $l8);
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l1)));
if ((($l8 > 0))) { goto B260; }
if ((($l8 !== -5764607523034234880))) { goto B259; }
B260:
namespace\f73(($l4 + 168) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 184));
B259:
$l9 = (namespace\__loadI64($l4 + 176));
$l10 = (namespace\__loadI32($l4 + 172));
$l11 = (namespace\__loadI32($l4 + 168));
goto B10;
B218:
$l12 = 1;
$l5 = 7;
B217:
namespace\f67(($l4 + 96) & 0xFFFFFFFF, $l1, $l8, $l6);
namespace\__store24($l4 + 360, 0, $l5, $l11);
$l8 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 352, $l8);
$l5 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 344, $l5);
namespace\__storeI64($l4 + 336, (namespace\__loadI64($l4 + 96)));
if (((((namespace\f66(($l4 + 336) & 0xFFFFFFFF, 1241056)) & 1) === 0))) { goto B298; }
namespace\f67($l4, ($l4 + 336) & 0xFFFFFFFF, 12, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l5);
$l10 = $l2 & 1;
$l9 = ($l10) ? 5 : 4;
$l10 = ($l10) ? 1051856 : 1052025;
$l8 = (namespace\__loadI64($l4 + 16));
$l5 = (namespace\__loadI64($l4 + 8));
$l2 = (namespace\__loadI32($l4 + 4));
$l13 = (namespace\__loadI32($l4));
if ((((namespace\__loadI64($l4 + 352)) >= 1))) { goto B297; }
goto B296;
B298:
if (((((namespace\f66(($l4 + 336) & 0xFFFFFFFF, 1241368)) & 1) === 0))) { goto B319; }
namespace\f67(($l4 + 24) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 10, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l5);
$l10 = $l2 & 1;
$l9 = ($l10) ? 4 : 5;
$l10 = ($l10) ? 1052025 : 1051856;
$l8 = (namespace\__loadI64($l4 + 40));
$l5 = (namespace\__loadI64($l4 + 32));
$l2 = (namespace\__loadI32($l4 + 28));
$l13 = (namespace\__loadI32($l4 + 24));
if ((((namespace\__loadI64($l4 + 352)) >= 1))) { goto B297; }
goto B296;
B319:
if (((((namespace\f66(($l4 + 336) & 0xFFFFFFFF, 1241512)) & 1) === 0))) { goto B340; }
namespace\f67(($l4 + 48) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 11, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l5);
$l10 = 1054371;
$l9 = 3;
$l8 = (namespace\__loadI64($l4 + 64));
$l5 = (namespace\__loadI64($l4 + 56));
$l2 = (namespace\__loadI32($l4 + 52));
$l13 = (namespace\__loadI32($l4 + 48));
if ((((namespace\__loadI64($l4 + 352)) >= 1))) { goto B297; }
goto B296;
B340:
if (((namespace\f66(($l4 + 336) & 0xFFFFFFFF, 1241392)) & 1)) { goto B360; }
if ((($l8 < 1))) { goto B364; }
namespace\f64(($l4 + 336) & 0xFFFFFFFF);
B364:
$l8 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 160, $l8);
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l1)));
if ((($l8 > 0))) { goto B295; }
if ((($l8 === -5764607523034234880))) { goto B295; }
goto B294;
B360:
namespace\f67(($l4 + 72) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 9, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l5);
$l10 = 1055336;
$l9 = 6;
$l8 = (namespace\__loadI64($l4 + 88));
$l5 = (namespace\__loadI64($l4 + 80));
$l2 = (namespace\__loadI32($l4 + 76));
$l13 = (namespace\__loadI32($l4 + 72));
if ((((namespace\__loadI64($l4 + 352)) < 1))) { goto B296; }
B297:
namespace\f64(($l4 + 336) & 0xFFFFFFFF);
B296:
namespace\__store24($l4 + 312, 0, $l9, $l10);
namespace\__storeI32($l4 + 288, $l13);
namespace\__storeI32($l4 + 292, $l2);
namespace\__storeI64($l4 + 296, $l5);
namespace\__storeI64($l4 + 304, $l8);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l5) === 0))) { goto B407; }
if ((($l12 === 0))) { goto B410; }
if ((((namespace\f21($l11, 1089044, 7)) === 0))) { goto B407; }
B410:
if ((($l8 < 1))) { goto B417; }
namespace\f64(($l4 + 288) & 0xFFFFFFFF);
B417:
$l8 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 136, $l8);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l1)));
if ((($l8 > 0))) { goto B430; }
if ((($l8 !== -5764607523034234880))) { goto B429; }
B430:
namespace\f73(($l4 + 120) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 136));
B429:
$l9 = (namespace\__loadI64($l4 + 128));
$l10 = (namespace\__loadI32($l4 + 124));
$l11 = (namespace\__loadI32($l4 + 120));
goto B10;
B407:
if (((($l3 & 255) === 0))) { goto B448; }
$l5 = (namespace\__loadI64($l4 + 328));
namespace\__storeI64($l4 + 280, $l5);
$l9 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 272, $l9);
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l4 + 312)));
$l1 = 0;
$l9 = namespace\__add64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l9), -3);
if ((((2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B461; }
$t125 = ($l9 & 0xFFFFFFFF);
if ($t125 === 0) { goto B465; } elseif ($t125 === 1) { goto B467; } elseif ($t125 === 2) { goto B466; } else { goto B465; }
B467:
$t126 = namespace\__loadI32($l4 + 264);
if ((((namespace\__loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 264) & 0xFFFFFFFF) : $t126))) !== 1952867692))) { goto B461; }
$l9 = 3;
$l1 = 1054371;
if ((($l5 < 1))) { goto B460; }
namespace\f64(($l4 + 312) & 0xFFFFFFFF);
goto B460;
B466:
$t130 = namespace\__loadI32($l4 + 264);
if (((namespace\f21((($l5 < -6917529027641081856)) ? (($l4 + 264) & 0xFFFFFFFF) : $t130, 1051856, 5)))) { goto B461; }
$l9 = 6;
$l1 = 1055336;
if ((($l5 < 1))) { goto B460; }
namespace\f64(($l4 + 312) & 0xFFFFFFFF);
goto B460;
B465:
$t134 = namespace\__loadI32($l4 + 264);
$l1 = (int)(((namespace\f21((($l5 < -6917529027641081856)) ? (($l4 + 264) & 0xFFFFFFFF) : $t134, 1054371, 3)) === 0));
B461:
if ((($l5 < 1))) { goto B497; }
namespace\f64(($l4 + 312) & 0xFFFFFFFF);
B497:
if ((($l1 === 0))) { goto B502; }
$l1 = (int)((($l3 & 255) === 1));
$l9 = ($l1) ? 5 : 4;
$l1 = ($l1) ? 1051856 : 1052025;
goto B460;
B502:
$l1 = (int)((($l3 & 255) === 1));
$l9 = ($l1) ? 4 : 5;
$l1 = ($l1) ? 1052025 : 1051856;
B460:
namespace\__store24($l4 + 312, 0, $l9, $l1);
B448:
namespace\__storeI64($l4 + 244, 0);
namespace\__storeI32($l4 + 240, 1097744);
namespace\__storeI64($l4 + 252, 0);
namespace\__storeI32($l4 + 260, 0);
namespace\f192(($l4 + 360) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
namespace\f192(($l4 + 312) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
namespace\f192(($l4 + 288) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B526; }
namespace\f64(($l4 + 288) & 0xFFFFFFFF);
B526:
$l8 = (namespace\__loadI64($l4 + 256));
$l9 = (namespace\__loadI64($l4 + 248));
$l10 = (namespace\__loadI32($l4 + 244));
$l11 = (namespace\__loadI32($l4 + 240));
goto B10;
B295:
namespace\f73(($l4 + 144) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 160));
B294:
$l9 = (namespace\__loadI64($l4 + 152));
$l10 = (namespace\__loadI32($l4 + 148));
$l11 = (namespace\__loadI32($l4 + 144));
goto B10;
B46:
$l8 = 0;
$l10 = 0;
goto B10;
B45:
$l11 = 1056681;
B10:
namespace\__storeI32($l0, $l11);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l4 + 384) & 0xFFFFFFFF;
}
}
