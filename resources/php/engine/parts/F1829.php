<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1829 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
if ((($l1 >= 65))) { goto B14; }
namespace\f65(($l2 + 288) & 0xFFFFFFFF, $l0);
$l4 = (namespace\__loadI64($l2 + 304));
namespace\__storeI64($l2 + 728, $l4);
$l5 = (namespace\__loadI64($l2 + 296));
namespace\__storeI64($l2 + 720, $l5);
namespace\__storeI64($l2 + 712, (namespace\__loadI64($l2 + 288)));
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B26; }
if ((($l4 < 1))) { goto B14; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
goto B14;
B26:
namespace\f968(($l2 + 312) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 328));
$l7 = (namespace\__loadI32($l2 + 312));
$l5 = (namespace\__loadI64($l2 + 320));
if ((($l5 !== 0))) { goto B39; }
namespace\f315($l7, 0, $l6);
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B14; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
goto B14;
B39:
$l3 = (F2001::run($l7, $l5, 1225424, 1, $l1)) & 255;
if ((($l3 === 2))) { goto B51; }
namespace\f315($l7, $l5, $l6);
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B14; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
goto B14;
B51:
$l3 = (F2001::run($l7, $l5, 1225328, 0, $l1)) & 255;
if ((($l3 === 2))) { goto B63; }
namespace\f315($l7, $l5, $l6);
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B14; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
goto B14;
B63:
$l3 = (F421::run($l7, 1225280));
if ((($l5 === 1))) { goto B77; }
if (((($l3 & 1) === 0))) { goto B77; }
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B82; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
B82:
namespace\__zero24($l2 + 688);
$l3 = ($l7 + 24) & 0xFFFFFFFF;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l4))) { goto B93; }
if ((!((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B98; }
namespace\f95(($l2 + 688) & 0xFFFFFFFF, 32);
B98:
$t27 = namespace\__loadI32($l3);
$l8 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$l0 = (int)(($l8 < -6917529027641081856));
$t29 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
namespace\f94(($l2 + 688) & 0xFFFFFFFF, ($l0) ? $l3 : $t27, ($l0) ? (((($l8 >> 56) & 255)) & 31) : $t29);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
B93:
namespace\f315($l7, $l5, $l6);
$l3 = (namespace\__loadI32($l2 + 688));
$l4 = (namespace\__loadI64($l2 + 696));
F706::run(($l2 + 8) & 0xFFFFFFFF, (($l4 === 0)) ? 1299584 : $l3, $l4);
$l4 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 536, $l4);
namespace\__storeI64($l2 + 528, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l2 + 520, (namespace\__loadI64($l2 + 8)));
if ((((namespace\__loadI64($l2 + 704)) === 0))) { goto B127; }
namespace\f80($l3);
B127:
$l3 = (F1829::run(($l2 + 520) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B135; }
namespace\f64(($l2 + 520) & 0xFFFFFFFF);
B135:
$l3 = $l3 ^ 1;
goto B14;
B77:
namespace\f315($l7, $l5, $l6);
F284::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 280));
namespace\__storeI64($l2 + 680, $l4);
namespace\__storeI64($l2 + 672, (namespace\__loadI64($l2 + 272)));
namespace\__storeI64($l2 + 664, (namespace\__loadI64($l2 + 264)));
$l3 = (namespace\f66(($l2 + 664) & 0xFFFFFFFF, 1225448));
if ((($l4 < 1))) { goto B154; }
namespace\f64(($l2 + 664) & 0xFFFFFFFF);
B154:
if (((($l3 & 1) === 0))) { goto B159; }
if (((((namespace\f923(($l2 + 712) & 0xFFFFFFFF, 1245272)) & 1) === 0))) { goto B159; }
$l4 = (namespace\__loadI64($l2 + 728));
$t48 = namespace\__loadI64($l2 + 720);
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t48;
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\f67(($l2 + 56) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 9, $l5);
$l4 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 512, $l4);
namespace\__storeI64($l2 + 504, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 496, (namespace\__loadI64($l2 + 56)));
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B180; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
B180:
namespace\f65(($l2 + 32) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 656, $l5);
namespace\__storeI64($l2 + 648, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 640, (namespace\__loadI64($l2 + 32)));
if ((($l4 < 1))) { goto B194; }
namespace\f64(($l2 + 496) & 0xFFFFFFFF);
B194:
F2002::run(($l2 + 408) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF);
if ((($l5 < 1))) { goto B200; }
namespace\f64(($l2 + 640) & 0xFFFFFFFF);
B200:
if (((namespace\__loadI328U($l2 + 408)))) { goto B205; }
$l3 = 0;
goto B14;
B205:
F2003::run(($l2 + 408) & 0xFFFFFFFF);
$l3 = 1;
goto B14;
B159:
if (((((namespace\f66(($l2 + 712) & 0xFFFFFFFF, 1235928)) & 1) === 0))) { goto B217; }
if (((namespace\f923(($l2 + 712) & 0xFFFFFFFF, 1245272)) & 1)) { goto B216; }
$l3 = 0;
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B14; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
goto B14;
B217:
$l3 = 0;
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B14; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
goto B14;
B216:
$l4 = (namespace\__loadI64($l2 + 728));
$t71 = namespace\__loadI64($l2 + 720);
$l4 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t71;
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B12; }
namespace\f67(($l2 + 240) & 0xFFFFFFFF, ($l2 + 712) & 0xFFFFFFFF, 1, $l5);
$l4 = (namespace\__loadI64($l2 + 256));
namespace\__storeI64($l2 + 400, $l4);
namespace\__storeI64($l2 + 392, (namespace\__loadI64($l2 + 248)));
namespace\__storeI64($l2 + 384, (namespace\__loadI64($l2 + 240)));
if ((((namespace\__loadI64($l2 + 728)) < 1))) { goto B253; }
namespace\f64(($l2 + 712) & 0xFFFFFFFF);
B253:
namespace\f65(($l2 + 216) & 0xFFFFFFFF, ($l2 + 384) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 232));
$l8 = (namespace\__loadI64($l2 + 224));
$l3 = (namespace\__loadI32($l2 + 220));
$l0 = (namespace\__loadI32($l2 + 216));
if ((($l4 < 1))) { goto B268; }
namespace\f64(($l2 + 384) & 0xFFFFFFFF);
B268:
namespace\__storeI64($l2 + 632, $l5);
namespace\__storeI64($l2 + 624, $l8);
namespace\__storeI32($l2 + 620, $l3);
namespace\__storeI32($l2 + 616, $l0);
F284::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 208));
namespace\__storeI64($l2 + 608, $l4);
namespace\__storeI64($l2 + 600, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l2 + 592, (namespace\__loadI64($l2 + 192)));
if (((((namespace\f66(($l2 + 616) & 0xFFFFFFFF, 1235928)) & 1) === 0))) { goto B289; }
if ((($l4 >= 1))) { goto B288; }
goto B286;
B289:
if (((((namespace\f66(($l2 + 592) & 0xFFFFFFFF, 1225304)) & 1) === 0))) { goto B297; }
if ((($l4 >= 1))) { goto B288; }
goto B286;
B297:
if (((((namespace\f66(($l2 + 592) & 0xFFFFFFFF, 1225472)) & 1) === 0))) { goto B287; }
if ((($l4 < 1))) { goto B286; }
B288:
namespace\f64(($l2 + 592) & 0xFFFFFFFF);
goto B286;
B287:
$l3 = (namespace\f66(($l2 + 592) & 0xFFFFFFFF, 1225448));
if ((($l4 < 1))) { goto B316; }
namespace\f64(($l2 + 592) & 0xFFFFFFFF);
B316:
if (((($l3 & 1) === 0))) { goto B285; }
B286:
$l3 = (F1829::run(($l2 + 616) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l2 + 632)) < 1))) { goto B14; }
namespace\f64(($l2 + 616) & 0xFFFFFFFF);
goto B14;
B285:
F1118::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, 1241760);
if ((((namespace\__loadI64($l2 + 176)) !== 0))) { goto B333; }
$l5 = (namespace\__loadI64($l2 + 184));
namespace\f67(($l2 + 152) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, 0, $l5);
$l8 = (namespace\__loadI64($l2 + 168));
namespace\__storeI64($l2 + 376, $l8);
namespace\__storeI64($l2 + 368, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 360, (namespace\__loadI64($l2 + 152)));
namespace\f65(($l2 + 128) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 144));
namespace\__storeI64($l2 + 584, $l4);
namespace\__storeI64($l2 + 576, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l2 + 568, (namespace\__loadI64($l2 + 128)));
if ((($l8 < 1))) { goto B355; }
namespace\f64(($l2 + 360) & 0xFFFFFFFF);
B355:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l5 === 0))) { goto B11; }
$l8 = (namespace\__loadI64($l2 + 632));
$t113 = namespace\__loadI64($l2 + 624);
namespace\f67(($l2 + 104) & 0xFFFFFFFF, ($l2 + 616) & 0xFFFFFFFF, $l5, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t113);
$l5 = (namespace\__loadI64($l2 + 120));
namespace\__storeI64($l2 + 352, $l5);
namespace\__storeI64($l2 + 344, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l2 + 336, (namespace\__loadI64($l2 + 104)));
if ((((namespace\__loadI64($l2 + 632)) < 1))) { goto B374; }
namespace\f64(($l2 + 616) & 0xFFFFFFFF);
B374:
namespace\f65(($l2 + 80) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l2 + 560, $l8);
namespace\__storeI64($l2 + 552, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 544, (namespace\__loadI64($l2 + 80)));
if ((($l5 < 1))) { goto B388; }
namespace\f64(($l2 + 336) & 0xFFFFFFFF);
B388:
$l3 = (F2004::run(($l2 + 568) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF));
if ((($l8 < 1))) { goto B395; }
namespace\f64(($l2 + 544) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 584));
B395:
if ((($l4 < 1))) { goto B14; }
namespace\f64(($l2 + 568) & 0xFFFFFFFF);
goto B14;
B333:
$l3 = 0;
if ((((namespace\__loadI64($l2 + 632)) < 1))) { goto B14; }
namespace\f64(($l2 + 616) & 0xFFFFFFFF);
B14:
$__bloodpdfEngineG0 = ($l2 + 736) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
B13:
namespace\f45(269109559, 109);
namespace\__trap();
B12:
namespace\f45(269109559, 131);
namespace\__trap();
B11:
namespace\f45(269109559, 180);
namespace\__trap();
}
}
