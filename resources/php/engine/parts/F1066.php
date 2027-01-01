<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1066 {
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 80) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 344, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l4 + 336, (namespace\__loadI64($l4 + 80)));
F887::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 328, $l5);
namespace\__storeI64($l4 + 320, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 312, (namespace\__loadI64($l4 + 56)));
$l1 = (namespace\f322(($l4 + 312) & 0xFFFFFFFF, 1228208));
if ((($l5 < 1))) { goto B44; }
namespace\f64(($l4 + 312) & 0xFFFFFFFF);
B44:
$l6 = $l1 & 1;
if ((($l6 === 0))) { goto B51; }
F1054::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 1228208);
if ((((namespace\__loadI64($l4 + 352)) >= 1))) { goto B50; }
goto B49;
B51:
F1054::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF, 1227944);
if ((((namespace\__loadI64($l4 + 352)) < 1))) { goto B49; }
B50:
namespace\f64(($l4 + 336) & 0xFFFFFFFF);
B49:
$l1 = 0;
if ((((namespace\__loadI328U($l4 + 280)) === 0))) { goto B69; }
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 256, (namespace\__loadI64($l4 + 288)));
F1028::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 256) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l4 + 272)) < 1))) { goto B80; }
namespace\f64(($l4 + 256) & 0xFFFFFFFF);
B80:
$l7 = (namespace\__loadI32($l4 + 232));
$l8 = (namespace\__loadI64($l4 + 240));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B88; }
$t23 = namespace\__loadI64($l4 + 248);
namespace\f325($l7, $l8, $t23);
goto B69;
B88:
$l9 = 0;
namespace\__fill($__bloodpdfEngineM, ($l4 + 360) & 0xFFFFFFFF, 0, 40);
F1992::run(($l4 + 360) & 0xFFFFFFFF, $l7);
$l10 = (namespace\__loadI328U($l4 + 384));
$l11 = (namespace\__loadI64($l4 + 376));
$l12 = (namespace\__loadI32($l4 + 360));
$l13 = (namespace\__loadI64($l4 + 368));
if ((($l13 === 0))) { goto B110; }
if (((((F1101::run($l12, $l2)) & 255) !== 1))) { goto B109; }
namespace\f325($l12, $l13, $l11);
$l14 = 0.5;
$l15 = 1;
$l9 = 0;
goto B108;
B110:
namespace\f325($l12, 0, $l11);
$l14 = 0.5;
$l15 = 1;
goto B108;
B109:
$l16 = 0;
namespace\__zero24($l4 + 208);
$l15 = ($l4 + 385) & 0xFFFFFFFF;
$l10 = 0;
$l17 = 3;
$l1 = $l12;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l18;
$l19 = $l10;
$l20 = (int)(($l13 === $l16));
if ((($l20 === 0))) { goto B150; }
$l21 = 1;
goto B149;
B150:
F887::run(($l4 + 32) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 200, $l5);
$l21 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 192, $l21);
namespace\__storeI32($l4 + 188, (namespace\__loadI32($l4 + 36)));
$l10 = (namespace\__loadI32($l4 + 32));
namespace\__storeI32($l4 + 184, $l10);
$l18 = (int)(($l5 < -6917529027641081856));
if ((((($l18) ? (((($l5 >> 56) & 255)) & 31) : $l21) !== 2))) { goto B148; }
if ((((namespace\__loadI3216U((($l18) ? (($l4 + 184) & 0xFFFFFFFF) : $l10))) !== 29793))) { goto B148; }
$l21 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l5 < 1))) { goto B149; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B149:
$l5 = (namespace\__loadI64($l4 + 216));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B142; }
$t42 = ($l5 & 0xFFFFFFFF);
if ($t42 === 0) { goto B141; } elseif ($t42 === 1) { goto B143; } else { goto B141; }
B148:
$l20 = (namespace\f63(1227992, ($l4 + 184) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B189; }
namespace\f64(($l4 + 184) & 0xFFFFFFFF);
B189:
$l10 = 1;
$l18 = 1;
$t45 = $l20;
if ($t45 === 0) { goto B196; } elseif ($t45 === 1) { goto B202; } elseif ($t45 === 2) { goto B201; } elseif ($t45 === 3) { goto B200; } elseif ($t45 === 4) { goto B199; } elseif ($t45 === 5) { goto B198; } else { goto B203; }
B203:
F892::run(($l4 + 360) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l4 + 360)) !== 1))) { goto B197; }
$l10 = (namespace\__loadI328U($l4 + 384));
namespace\__storeI32($l4 + 176, (namespace\__loadI32($l15)));
namespace\__storeI32($l4 + 179, (namespace\__loadI32($l15 + 3)));
if (((((($l10 + 4294967295) & 0xFFFFFFFF) & 255) >= 2))) { goto B197; }
$l22 = (namespace\__loadF64($l4 + 376));
$l23 = (namespace\__loadF64($l4 + 368));
$l18 = (namespace\f74(($l4 + 208) & 0xFFFFFFFF, 24, 1984780607));
namespace\__storeF64($l18 + 8, $l22);
namespace\__storeF64($l18, $l23);
namespace\__storeI328($l18 + 16, $l10);
namespace\__storeI32($l18 + 17, (namespace\__loadI32($l4 + 176)));
namespace\__storeI32($l18 + 20, (namespace\__loadI32($l4 + 179)));
goto B197;
B202:
$l18 = 0;
$l10 = 1;
goto B196;
B201:
$l17 = 0;
goto B197;
B200:
$l17 = 1;
goto B197;
B199:
$l17 = 2;
goto B197;
B198:
$l17 = 3;
B197:
$l10 = $l19;
$l18 = $l9;
B196:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B143:
$l1 = (namespace\__loadI32($l4 + 208));
$l10 = (namespace\__loadI328U($l1 + 16));
$l22 = (namespace\__loadF64($l1 + 8));
$l14 = (namespace\__loadF64($l1));
if ((((namespace\__loadI64($l4 + 224)) === 0))) { goto B265; }
namespace\f85($l1);
B265:
$l15 = 1;
$l9 = ($l19 & 1) ? $l9 : 1;
$l24 = 0;
$l17 = 4;
if (((($l10 & 255) !== 1))) { goto B275; }
$l15 = 0;
$l25 = $l14;
goto B138;
B275:
$l24 = 1;
$l14 = namespace\__fdiv($l22, (100.0));
$l25 = $l14;
goto B138;
B142:
$l1 = (namespace\__loadI32($l4 + 208));
$l10 = (namespace\__loadI328U((($l1 + 40) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI328U($l1 + 16));
$l22 = (namespace\__loadF64($l1 + 8));
$l23 = (namespace\__loadF64($l1));
if ((((namespace\__loadI64($l4 + 224)) === 0))) { goto B301; }
namespace\f85($l1);
B301:
$l15 = 1;
$l24 = (int)((($l18 & 255) !== 1));
$l25 = ($l24) ? (namespace\__fdiv($l22, (100.0))) : $l23;
$l9 = ($l19 & 1) ? $l9 : 0;
$l17 = 4;
if (((($l10 & 255) !== 1))) { goto B140; }
$l15 = 0;
goto B138;
B141:
$l14 = 0.5;
$l15 = 1;
if ((((namespace\__loadI64($l4 + 224)) === 0))) { goto B139; }
namespace\f85((namespace\__loadI6432U($l4 + 208)));
goto B139;
B140:
$l14 = namespace\__fdiv($l26, (100.0));
goto B138;
B139:
$l24 = 1;
$l25 = 0.5;
B138:
if (($l20)) { goto B335; }
namespace\__storeI64($l4 + 156, 0);
namespace\__storeI32($l4 + 152, 1098060);
namespace\__storeI64($l4 + 164, 0);
namespace\__storeI32($l4 + 172, 0);
$l5 = (\is_int($v64 = $l13 - $l21) ? $v64 : namespace\__sub64($l13, $l21));
$l16 = ((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l1 = ($l12 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== 0))) { goto B347; }
$l5 = (namespace\__loadI64($l4 + 160));
goto B334;
B347:
F887::run(($l4 + 8) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 120, $l5);
$l21 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 112, $l21);
namespace\__storeI32($l4 + 108, (namespace\__loadI32($l4 + 12)));
$l18 = (namespace\__loadI32($l4 + 8));
namespace\__storeI32($l4 + 104, $l18);
$l10 = 0;
$l20 = (int)(($l5 < -6917529027641081856));
if ((((($l20) ? (((($l5 >> 56) & 255)) & 31) : $l21) !== 2))) { goto B367; }
$l10 = (int)(((namespace\__loadI3216U((($l20) ? (($l4 + 104) & 0xFFFFFFFF) : $l18))) === 28265));
B367:
if ((($l5 < 1))) { goto B374; }
namespace\f64(($l4 + 104) & 0xFFFFFFFF);
B374:
$l5 = (namespace\__loadI64($l4 + 160));
if (($l10)) { goto B334; }
$l21 = (namespace\__loadI64($l4 + 168));
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l5) === 0))) { goto B383; }
namespace\f187(($l4 + 152) & 0xFFFFFFFF, 1094620, 1, 1984780607);
B383:
$t91 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l10 = (int)(($l5 < -6917529027641081856));
$t93 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
F92::run(($l4 + 152) & 0xFFFFFFFF, ($l10) ? $l1 : $t91, ($l10) ? (((($l5 >> 56) & 255)) & 31) : $t93, 1984780607);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B335:
namespace\f325($l12, $l13, $l11);
$l22 = 0.5;
goto B333;
B334:
namespace\f325($l12, $l13, $l11);
$l16 = (namespace\__loadI64($l4 + 168));
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l5) === 0))) { goto B406; }
F1996::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, $l3);
if ((($l16 < 1))) { goto B412; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
B412:
$l18 = (namespace\__loadI328U($l4 + 384));
$l22 = (namespace\__loadF64($l4 + 376));
$l20 = (namespace\__loadI328U($l4 + 368));
$l23 = (namespace\__loadF64($l4 + 360));
$l10 = 1;
goto B106;
B406:
$l22 = 0.5;
$l10 = 1;
if ((($l16 < 1))) { goto B332; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
B333:
$l10 = 1;
B332:
$l18 = 1;
$l20 = 1;
goto B107;
B108:
$l17 = 3;
$l24 = 1;
$l25 = 0.5;
$l18 = 1;
$l20 = 1;
$l22 = 0.5;
B107:
$l23 = 0.5;
B106:
$l1 = 0;
F1993::run(($l4 + 128) & 0xFFFFFFFF, $l7, $l8, $l10 & 255, $l2, $l3, 0, 1);
$t102 = namespace\__loadI64($l4 + 248);
namespace\f325($l7, $l8, $t102);
$t103 = namespace\__loadI64($l4 + 136);
if ((((1 ^ \PHP_INT_MIN) < ($t103 ^ \PHP_INT_MIN)))) { goto B453; }
if ((((namespace\__loadI64($l4 + 144)) === 0))) { goto B69; }
namespace\f85((namespace\__loadI6432U($l4 + 128)));
goto B69;
B453:
namespace\__storeI328($l0 + 152, 1);
namespace\__storeI328($l0 + 151, $l6);
namespace\__storeI328($l0 + 150, $l17);
namespace\__storeI328($l0 + 149, $l9);
namespace\__storeI328($l0 + 148, $l15);
namespace\__storeI328($l0 + 147, $l24);
namespace\__storeI64($l0 + 136, 0);
namespace\__storeF64($l0 + 128, $l22);
namespace\__storeF64($l0 + 120, $l23);
namespace\__storeF64($l0 + 112, $l14);
namespace\__storeF64($l0 + 104, $l25);
namespace\__storeF64($l0 + 96, $l22);
namespace\__storeF64($l0 + 88, $l23);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l4 + 136)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l4 + 144)));
namespace\__storeI328($l0 + 146, $l18 & 1);
namespace\__storeI328($l0 + 145, $l20 & 1);
namespace\__storeI328($l0 + 144, $l15 & $l24);
$l1 = 1;
B69:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
