<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F922 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 256) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 272));
namespace\__storeI64($l2 + 416, $l3);
namespace\__storeI64($l2 + 408, (namespace\__loadI64($l2 + 264)));
namespace\__storeI64($l2 + 400, (namespace\__loadI64($l2 + 256)));
F284::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 248));
$l5 = (namespace\__loadI64($l2 + 240));
$l6 = (namespace\__loadI32($l2 + 236));
$l1 = (namespace\__loadI32($l2 + 232));
if ((($l3 < 1))) { goto B30; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B30:
namespace\__storeI32($l2 + 452, $l6);
namespace\__storeI32($l2 + 448, $l1);
namespace\__storeI64($l2 + 464, $l4);
namespace\__storeI64($l2 + 456, $l5);
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((($l3 !== 4))) { goto B40; }
if (((namespace\f21(($l6) ? (($l2 + 448) & 0xFFFFFFFF) : $l1, 1058549, 4)))) { goto B40; }
$l5 = 1;
$l3 = 0;
if ((($l4 < 1))) { goto B39; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
goto B39;
B40:
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1245248)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235568)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235472)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1236048)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235400)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235760)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235952)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235712)) & 1)) { goto B56; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235664)) & 1)) { goto B56; }
if (((((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1236000)) & 1) === 0))) { goto B55; }
B56:
if (((((namespace\f923(($l2 + 448) & 0xFFFFFFFF, 1245272)) & 1) === 0))) { goto B55; }
namespace\f93(($l2 + 520) & 0xFFFFFFFF, (\is_int($v64 = $l3 + 16) ? $v64 : namespace\__add64($l3, 16)));
$l7 = (($l4 < -6917529027641081856)) ? (($l2 + 448) & 0xFFFFFFFF) : $l1;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B97; }
$l1 = ($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI328U($l1));
if ((($l4 === 0))) { goto B103; }
$l8 = (namespace\__loadI328U((($l1 + 4294967295) & 0xFFFFFFFF)));
if ((((int)(($l8 !== 46))) & ((int)((((($l8 + 4294967248) & 0xFFFFFFFF) & 255) > 9))))) { goto B103; }
if (((((($l6 + 4294967199) & 0xFFFFFFFF) & 255) > 25))) { goto B103; }
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l5))) { goto B115; }
$l5 = $l3;
goto B96;
B115:
if (((((((namespace\__loadI328U($l1)) + 4294967199) & 0xFFFFFFFF) & 255) > 25))) { goto B96; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B103:
namespace\f95(($l2 + 520) & 0xFFFFFFFF, $l6);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B97:
$l8 = (namespace\__loadI32($l2 + 520));
$l4 = (namespace\__loadI64($l2 + 528));
F706::run(($l2 + 32) & 0xFFFFFFFF, (($l4 === 0)) ? 1299584 : $l8, $l4);
$l4 = (namespace\__loadI64($l2 + 48));
$l5 = (namespace\__loadI64($l2 + 40));
$l1 = (namespace\__loadI32($l2 + 36));
$l6 = (namespace\__loadI32($l2 + 32));
if ((((namespace\__loadI64($l2 + 536)) === 0))) { goto B146; }
namespace\f80($l8);
B146:
namespace\__storeI32($l2 + 376, $l6);
namespace\__storeI32($l2 + 380, $l1);
namespace\__storeI64($l2 + 384, $l5);
namespace\__storeI64($l2 + 392, $l4);
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B156; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B156:
F924::run(($l2 + 424) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
if ((($l4 < 1))) { goto B163; }
namespace\f64(($l2 + 376) & 0xFFFFFFFF);
B163:
$l5 = 0;
if ((((namespace\__loadI328U($l2 + 424)) === 1))) { goto B169; }
$l3 = 0;
goto B39;
B169:
$l3 = 0;
if (((namespace\__loadI328U($l2 + 440)) & 1)) { goto B39; }
$l3 = (namespace\__loadI64($l2 + 432));
$l5 = 1;
goto B39;
B96:
namespace\f67(($l2 + 8) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, $l4, $l5);
$l9 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 512, $l9);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 504, $l4);
$l6 = (namespace\__loadI32($l2 + 12));
namespace\__storeI32($l2 + 500, $l6);
$l1 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 496, $l1);
$l8 = (int)(($l9 < -6917529027641081856));
$l10 = namespace\__add64((($l8) ? (((($l9 >> 56) & 255)) & 31) : $l4), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B198; }
$l8 = ($l8) ? (($l2 + 496) & 0xFFFFFFFF) : $l1;
$t64 = ($l10 & 0xFFFFFFFF);
if ($t64 === 0) { goto B208; } elseif ($t64 === 1) { goto B207; } else { goto B208; }
B208:
$t65 = namespace\__loadI648U((($l8 + 1) & 0xFFFFFFFF));
$t66 = namespace\__loadI648U($l8);
$t67 = namespace\__loadI648U((($l8 + 2) & 0xFFFFFFFF));
$l10 = (($t65 << (8 & 63)) | $t66) | ($t67 << (16 & 63));
if ((($l10 === 6578546))) { goto B206; }
if ((($l10 !== 6776164))) { goto B198; }
$l4 = 2;
$l1 = 1089206;
if ((($l9 >= 1))) { goto B205; }
goto B204;
B207:
$l8 = (namespace\__loadI32($l8));
if ((($l8 === 1684107879))) { goto B226; }
if ((($l8 !== 1852994932))) { goto B198; }
$l4 = 4;
$l1 = 1089237;
if ((($l9 >= 1))) { goto B205; }
goto B204;
B226:
$l4 = 4;
$l1 = 1088711;
if ((($l9 >= 1))) { goto B205; }
goto B204;
B206:
$l4 = 18;
$l1 = 1089051;
if ((($l9 < 1))) { goto B204; }
B205:
namespace\f64(($l2 + 496) & 0xFFFFFFFF);
B204:
$l9 = 0;
$l6 = 0;
B198:
namespace\__storeI32($l2 + 476, $l6);
namespace\__storeI64($l2 + 488, $l9);
namespace\__storeI64($l2 + 480, $l4);
$l6 = (int)(($l9 < -6917529027641081856));
$l4 = ($l6) ? (((($l9 >> 56) & 255)) & 31) : $l4;
namespace\__storeI32($l2 + 472, $l1);
$l1 = ($l6) ? (($l2 + 472) & 0xFFFFFFFF) : $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B262; }
$t78 = namespace\__loadI328U($l1);
namespace\f95(($l2 + 520) & 0xFFFFFFFF, $t78);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B262:
$l4 = $l5;
if ((($l9 < 1))) { continue 1; }
namespace\f64(($l2 + 472) & 0xFFFFFFFF);
$l4 = $l5;
continue 1;
}
B55:
if (((((namespace\f923(($l2 + 448) & 0xFFFFFFFF, 1226312)) & 1) === 0))) { goto B286; }
$l4 = (\is_int($v64 = $l3 + -3) ? $v64 : namespace\__add64($l3, -3));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B285; }
namespace\f67(($l2 + 72) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 368, $l4);
namespace\__storeI64($l2 + 360, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 352, (namespace\__loadI64($l2 + 72)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B301; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B301:
F925::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 64));
$l5 = (namespace\__loadI64($l2 + 56));
if ((($l4 < 1))) { goto B39; }
namespace\f64(($l2 + 352) & 0xFFFFFFFF);
goto B39;
B286:
if (((((namespace\f923(($l2 + 448) & 0xFFFFFFFF, 1226264)) & 1) === 0))) { goto B317; }
$l4 = (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B284; }
namespace\f67(($l2 + 112) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 128));
namespace\__storeI64($l2 + 344, $l4);
namespace\__storeI64($l2 + 336, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l2 + 328, (namespace\__loadI64($l2 + 112)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B332; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B332:
F925::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 328) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 104));
$l3 = (namespace\__loadI64($l2 + 96));
if ((($l4 < 1))) { goto B343; }
namespace\f64(($l2 + 328) & 0xFFFFFFFF);
B343:
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (0.9))))[1]) : 0;
$l5 = $l1;
goto B39;
B317:
if (((((namespace\f923(($l2 + 448) & 0xFFFFFFFF, 1226288)) & 1) === 0))) { goto B353; }
$l4 = (\is_int($v64 = $l3 + -3) ? $v64 : namespace\__add64($l3, -3));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B283; }
namespace\f67(($l2 + 152) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 168));
namespace\__storeI64($l2 + 320, $l4);
namespace\__storeI64($l2 + 312, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 304, (namespace\__loadI64($l2 + 152)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B368; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B368:
F925::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 144));
$l3 = (namespace\__loadI64($l2 + 136));
if ((($l4 < 1))) { goto B379; }
namespace\f64(($l2 + 304) & 0xFFFFFFFF);
B379:
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (57.29577951308232))))[1]) : 0;
$l5 = $l1;
goto B39;
B353:
if (((namespace\f923(($l2 + 448) & 0xFFFFFFFF, 1226192)) & 1)) { goto B282; }
F925::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 224));
$l5 = (namespace\__loadI64($l2 + 216));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B39; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
goto B39;
B285:
namespace\f45(1291196051, 82);
namespace\__trap();
B284:
namespace\f45(1291196051, 96);
namespace\__trap();
B283:
namespace\f45(1291196051, 115);
namespace\__trap();
B282:
$l4 = (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B412; }
namespace\f67(($l2 + 192) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 208));
namespace\__storeI64($l2 + 296, $l4);
namespace\__storeI64($l2 + 288, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l2 + 280, (namespace\__loadI64($l2 + 192)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B424; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B424:
F925::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 184));
$l3 = (namespace\__loadI64($l2 + 176));
if ((($l4 < 1))) { goto B435; }
namespace\f64(($l2 + 280) & 0xFFFFFFFF);
B435:
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (360.0))))[1]) : 0;
$l5 = $l1;
goto B39;
B412:
namespace\f45(1291196051, 134);
namespace\__trap();
B39:
namespace\__storeI64($l0, $l5);
namespace\__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 544) & 0xFFFFFFFF;
}
}
