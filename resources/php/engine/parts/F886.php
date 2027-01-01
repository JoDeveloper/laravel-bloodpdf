<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F886 {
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
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 256) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 272));
namespace\__storeI64($l2 + 416, $l3);
namespace\__storeI64($l2 + 408, (namespace\__loadI64($l2 + 264)));
namespace\__storeI64($l2 + 400, (namespace\__loadI64($l2 + 256)));
F670::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 248));
$l5 = (namespace\__loadI64($l2 + 240));
$l6 = (namespace\__loadI32($l2 + 236));
$l1 = (namespace\__loadI32($l2 + 232));
if ((($l3 < 1))) { goto B31; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B31:
namespace\__storeI32($l2 + 452, $l6);
namespace\__storeI32($l2 + 448, $l1);
namespace\__storeI64($l2 + 464, $l4);
namespace\__storeI64($l2 + 456, $l5);
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((($l3 !== 4))) { goto B41; }
if ((((namespace\__loadI32((($l6) ? (($l2 + 448) & 0xFFFFFFFF) : $l1))) !== 1701736302))) { goto B41; }
$l5 = 1;
$l3 = 0;
if ((($l4 < 1))) { goto B40; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
goto B40;
B41:
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1244304)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235328)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235232)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235808)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235160)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235520)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235712)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235472)) & 1)) { goto B57; }
if (((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235424)) & 1)) { goto B57; }
if (((((namespace\f66(($l2 + 448) & 0xFFFFFFFF, 1235760)) & 1) === 0))) { goto B56; }
B57:
if (((((namespace\f887(($l2 + 448) & 0xFFFFFFFF, 1244328)) & 1) === 0))) { goto B56; }
namespace\f97(($l2 + 520) & 0xFFFFFFFF, (\is_int($v64 = $l3 + 16) ? $v64 : namespace\__add64($l3, 16)));
$l7 = (($l4 < -6917529027641081856)) ? (($l2 + 448) & 0xFFFFFFFF) : $l1;
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B99; }
$l9 = ($l4 & 0xFFFFFFFF);
$l1 = ($l7 + $l9) & 0xFFFFFFFF;
$l6 = (namespace\__loadI328U($l1));
if ((($l4 === 0))) { goto B106; }
$l9 = (namespace\__loadI328U((($l8 + $l9) & 0xFFFFFFFF)));
if ((((int)(($l9 !== 46))) & ((int)((((($l9 + 4294967248) & 0xFFFFFFFF) & 255) > 9))))) { goto B106; }
if (((((($l6 + 4294967199) & 0xFFFFFFFF) & 255) > 25))) { goto B106; }
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l5))) { goto B118; }
$l5 = $l3;
goto B98;
B118:
if (((((((namespace\__loadI328U($l1)) + 4294967199) & 0xFFFFFFFF) & 255) > 25))) { goto B98; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B106:
namespace\f99(($l2 + 520) & 0xFFFFFFFF, $l6);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B99:
$l9 = (namespace\__loadI32($l2 + 520));
$l4 = (namespace\__loadI64($l2 + 528));
F639::run(($l2 + 32) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $l9, $l4);
$l4 = (namespace\__loadI64($l2 + 48));
$l5 = (namespace\__loadI64($l2 + 40));
$l1 = (namespace\__loadI32($l2 + 36));
$l6 = (namespace\__loadI32($l2 + 32));
if ((((namespace\__loadI64($l2 + 536)) === 0))) { goto B149; }
namespace\f85($l9);
B149:
namespace\__storeI32($l2 + 376, $l6);
namespace\__storeI32($l2 + 380, $l1);
namespace\__storeI64($l2 + 384, $l5);
namespace\__storeI64($l2 + 392, $l4);
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B159; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B159:
F888::run(($l2 + 424) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
if ((($l4 < 1))) { goto B166; }
namespace\f64(($l2 + 376) & 0xFFFFFFFF);
B166:
$l5 = 0;
if ((((namespace\__loadI328U($l2 + 424)) === 1))) { goto B172; }
$l3 = 0;
goto B40;
B172:
$l3 = 0;
if (((namespace\__loadI328U($l2 + 440)) & 1)) { goto B40; }
$l3 = (namespace\__loadI64($l2 + 432));
$l5 = 1;
goto B40;
B98:
namespace\f67(($l2 + 8) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, $l4, $l5);
$l10 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 512, $l10);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 504, $l4);
$l6 = (namespace\__loadI32($l2 + 12));
namespace\__storeI32($l2 + 500, $l6);
$l1 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 496, $l1);
$l9 = (int)(($l10 < -6917529027641081856));
$l11 = namespace\__add64((($l9) ? (((($l10 >> 56) & 255)) & 31) : $l4), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B201; }
$l9 = ($l9) ? (($l2 + 496) & 0xFFFFFFFF) : $l1;
$t64 = ($l11 & 0xFFFFFFFF);
if ($t64 === 0) { goto B211; } elseif ($t64 === 1) { goto B210; } else { goto B211; }
B211:
$t65 = namespace\__loadI648U((($l9 + 1) & 0xFFFFFFFF));
$t66 = namespace\__loadI648U($l9);
$t67 = namespace\__loadI648U((($l9 + 2) & 0xFFFFFFFF));
$l11 = (($t65 << (8 & 63)) | $t66) | ($t67 << (16 & 63));
if ((($l11 === 6578546))) { goto B209; }
if ((($l11 !== 6776164))) { goto B201; }
$l4 = 2;
$l1 = 1088359;
if ((($l10 >= 1))) { goto B208; }
goto B207;
B210:
$l9 = (namespace\__loadI32($l9));
if ((($l9 === 1684107879))) { goto B229; }
if ((($l9 !== 1852994932))) { goto B201; }
$l4 = 4;
$l1 = 1088390;
if ((($l10 >= 1))) { goto B208; }
goto B207;
B229:
$l4 = 4;
$l1 = 1087879;
if ((($l10 >= 1))) { goto B208; }
goto B207;
B209:
$l4 = 18;
$l1 = 1088219;
if ((($l10 < 1))) { goto B207; }
B208:
namespace\f64(($l2 + 496) & 0xFFFFFFFF);
B207:
$l10 = 0;
$l6 = 0;
B201:
namespace\__storeI32($l2 + 476, $l6);
namespace\__storeI64($l2 + 488, $l10);
namespace\__storeI64($l2 + 480, $l4);
$l6 = (int)(($l10 < -6917529027641081856));
$l4 = ($l6) ? (((($l10 >> 56) & 255)) & 31) : $l4;
namespace\__storeI32($l2 + 472, $l1);
$l1 = ($l6) ? (($l2 + 472) & 0xFFFFFFFF) : $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B265; }
$t78 = namespace\__loadI328U($l1);
namespace\f99(($l2 + 520) & 0xFFFFFFFF, $t78);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B265:
$l4 = $l5;
if ((($l10 < 1))) { continue 1; }
namespace\f64(($l2 + 472) & 0xFFFFFFFF);
$l4 = $l5;
continue 1;
}
B56:
if (((((namespace\f887(($l2 + 448) & 0xFFFFFFFF, 1228608)) & 1) === 0))) { goto B289; }
$l4 = (\is_int($v64 = $l3 + -3) ? $v64 : namespace\__add64($l3, -3));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B288; }
namespace\f67(($l2 + 72) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 368, $l4);
namespace\__storeI64($l2 + 360, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 352, (namespace\__loadI64($l2 + 72)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B304; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B304:
F889::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 64));
$l5 = (namespace\__loadI64($l2 + 56));
if ((($l4 < 1))) { goto B40; }
namespace\f64(($l2 + 352) & 0xFFFFFFFF);
goto B40;
B289:
if (((((namespace\f887(($l2 + 448) & 0xFFFFFFFF, 1228560)) & 1) === 0))) { goto B320; }
$l4 = (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B287; }
namespace\f67(($l2 + 112) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 128));
namespace\__storeI64($l2 + 344, $l4);
namespace\__storeI64($l2 + 336, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l2 + 328, (namespace\__loadI64($l2 + 112)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B335; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B335:
F889::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 328) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 104));
$l3 = (namespace\__loadI64($l2 + 96));
if ((($l4 < 1))) { goto B346; }
namespace\f64(($l2 + 328) & 0xFFFFFFFF);
B346:
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (0.9))))[1]) : 0;
$l5 = $l1;
goto B40;
B320:
if (((((namespace\f887(($l2 + 448) & 0xFFFFFFFF, 1228584)) & 1) === 0))) { goto B356; }
$l4 = (\is_int($v64 = $l3 + -3) ? $v64 : namespace\__add64($l3, -3));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B286; }
namespace\f67(($l2 + 152) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 168));
namespace\__storeI64($l2 + 320, $l4);
namespace\__storeI64($l2 + 312, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 304, (namespace\__loadI64($l2 + 152)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B371; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B371:
F889::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 144));
$l3 = (namespace\__loadI64($l2 + 136));
if ((($l4 < 1))) { goto B382; }
namespace\f64(($l2 + 304) & 0xFFFFFFFF);
B382:
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (57.29577951308232))))[1]) : 0;
$l5 = $l1;
goto B40;
B356:
if (((namespace\f887(($l2 + 448) & 0xFFFFFFFF, 1228488)) & 1)) { goto B285; }
F889::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 224));
$l5 = (namespace\__loadI64($l2 + 216));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B40; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
goto B40;
B288:
namespace\f45(1291196051, 82);
namespace\__trap();
B287:
namespace\f45(1291196051, 96);
namespace\__trap();
B286:
namespace\f45(1291196051, 115);
namespace\__trap();
B285:
$l4 = (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B415; }
namespace\f67(($l2 + 192) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 208));
namespace\__storeI64($l2 + 296, $l4);
namespace\__storeI64($l2 + 288, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l2 + 280, (namespace\__loadI64($l2 + 192)));
if ((((namespace\__loadI64($l2 + 464)) < 1))) { goto B427; }
namespace\f64(($l2 + 448) & 0xFFFFFFFF);
B427:
F889::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 184));
$l3 = (namespace\__loadI64($l2 + 176));
if ((($l4 < 1))) { goto B438; }
namespace\f64(($l2 + 280) & 0xFFFFFFFF);
B438:
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (360.0))))[1]) : 0;
$l5 = $l1;
goto B40;
B415:
namespace\f45(1291196051, 134);
namespace\__trap();
B40:
namespace\__storeI64($l0, $l5);
namespace\__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 544) & 0xFFFFFFFF;
}
}
