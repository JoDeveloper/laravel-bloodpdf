<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1099 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 232) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 248));
namespace\__storeI64($l2 + 392, $l3);
namespace\__storeI64($l2 + 384, (namespace\__loadI64($l2 + 240)));
namespace\__storeI64($l2 + 376, (namespace\__loadI64($l2 + 232)));
F884::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 224));
$l5 = (namespace\__loadI64($l2 + 216));
$l6 = (namespace\__loadI32($l2 + 212));
$l1 = (namespace\__loadI32($l2 + 208));
if ((($l3 < 1))) { goto B25; }
namespace\f64(($l2 + 376) & 0xFFFFFFFF);
B25:
namespace\__storeI32($l2 + 428, $l6);
namespace\__storeI64($l2 + 440, $l4);
namespace\__storeI64($l2 + 432, $l5);
namespace\__storeI32($l2 + 424, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l5 = (\is_int($v64 = $l3 + -6) ? $v64 : namespace\__add64($l3, -6));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B36; }
$l1 = ($l6) ? (($l2 + 424) & 0xFFFFFFFF) : $l1;
$t9 = ($l5 & 0xFFFFFFFF);
if ($t9 === 0) { goto B44; } elseif ($t9 === 1) { goto B43; } else { goto B44; }
B44:
if (((namespace\f21($l1, 1055962, 6)))) { goto B48; }
if ((($l4 < 1))) { goto B52; }
namespace\f64(($l2 + 424) & 0xFFFFFFFF);
B52:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0 + 8, 0);
goto B35;
B48:
if (((namespace\f21($l1, 1060349, 6)))) { goto B36; }
if ((($l4 < 1))) { goto B64; }
namespace\f64(($l2 + 424) & 0xFFFFFFFF);
B64:
namespace\__storeI64($l0 + 16, 0);
$l1 = 1;
namespace\__storeI328($l0 + 8, 1);
goto B34;
B43:
if (((namespace\f21($l1, 1057626, 7)))) { goto B36; }
if ((($l4 < 1))) { goto B77; }
namespace\f64(($l2 + 424) & 0xFFFFFFFF);
B77:
namespace\__storeI64($l0 + 16, 4624070917402656768);
namespace\__storeI328($l0 + 8, 2);
goto B35;
B36:
if (((namespace\f66(($l2 + 424) & 0xFFFFFFFF, 1228488)) & 1)) { goto B88; }
if (((((namespace\f66(($l2 + 424) & 0xFFFFFFFF, 1228344)) & 1) === 0))) { goto B87; }
B88:
namespace\f67(($l2 + 184) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF, 8, $l3);
namespace\__storeI64($l2 + 368, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l2 + 360, (namespace\__loadI64($l2 + 192)));
namespace\__storeI64($l2 + 352, (namespace\__loadI64($l2 + 184)));
if ((((namespace\__loadI64($l2 + 440)) < 1))) { goto B103; }
namespace\f64(($l2 + 424) & 0xFFFFFFFF);
B103:
namespace\f65(($l2 + 160) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 176));
$l5 = (namespace\__loadI64($l2 + 168));
$l1 = (namespace\__loadI32($l2 + 164));
$l6 = (namespace\__loadI32($l2 + 160));
if ((((namespace\__loadI64($l2 + 368)) < 1))) { goto B118; }
namespace\f64(($l2 + 352) & 0xFFFFFFFF);
B118:
namespace\__storeI32($l2 + 404, $l1);
namespace\__storeI32($l2 + 400, $l6);
namespace\__storeI64($l2 + 416, $l4);
namespace\__storeI64($l2 + 408, $l5);
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if (((((int)(($l5 === 0))) === 0))) { goto B86; }
if ((($l4 < 1))) { goto B131; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B131:
namespace\__storeI64($l0 + 16, 4624070917402656768);
namespace\__storeI328($l0 + 8, 2);
goto B35;
B87:
$l1 = 0;
if ((($l4 < 1))) { goto B34; }
namespace\f64(($l2 + 424) & 0xFFFFFFFF);
goto B34;
B86:
if (((((namespace\f885(($l2 + 400) & 0xFFFFFFFF, 1228440)) & 1) === 0))) { goto B152; }
$l4 = (\is_int($v64 = $l5 + -3) ? $v64 : namespace\__add64($l5, -3));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B151; }
namespace\f67(($l2 + 16) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$l3 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 344, $l3);
namespace\__storeI64($l2 + 336, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l2 + 328, (namespace\__loadI64($l2 + 16)));
if ((((namespace\__loadI64($l2 + 416)) < 1))) { goto B167; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B167:
F887::run($l2, ($l2 + 328) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 8));
$l4 = (namespace\__loadI64($l2));
if ((($l3 < 1))) { goto B147; }
namespace\f64(($l2 + 328) & 0xFFFFFFFF);
goto B147;
B152:
if (((((namespace\f885(($l2 + 400) & 0xFFFFFFFF, 1228416)) & 1) === 0))) { goto B183; }
$l4 = (\is_int($v64 = $l5 + -3) ? $v64 : namespace\__add64($l5, -3));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B150; }
namespace\f67(($l2 + 56) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$l5 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 320, $l5);
namespace\__storeI64($l2 + 312, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 304, (namespace\__loadI64($l2 + 56)));
if ((((namespace\__loadI64($l2 + 416)) < 1))) { goto B198; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B198:
F887::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 48));
$l4 = (namespace\__loadI64($l2 + 40));
if ((($l5 < 1))) { goto B209; }
namespace\f64(($l2 + 304) & 0xFFFFFFFF);
B209:
$l5 = 0;
if ((($l4 !== 1))) { goto B147; }
$l5 = \unpack('q', \pack('e', (namespace\__fdiv(((\unpack('e', \pack('q', $l3))[1]) * (180.0)), (3.141592653589793)))))[1];
$l4 = 1;
goto B147;
B183:
if (((namespace\f885(($l2 + 400) & 0xFFFFFFFF, 1228392)) & 1)) { goto B148; }
if (((((namespace\f885(($l2 + 400) & 0xFFFFFFFF, 1228320)) & 1) === 0))) { goto B224; }
$l4 = (\is_int($v64 = $l5 + -4) ? $v64 : namespace\__add64($l5, -4));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B149; }
namespace\f67(($l2 + 136) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$l5 = (namespace\__loadI64($l2 + 152));
namespace\__storeI64($l2 + 272, $l5);
namespace\__storeI64($l2 + 264, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l2 + 256, (namespace\__loadI64($l2 + 136)));
if ((((namespace\__loadI64($l2 + 416)) < 1))) { goto B239; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B239:
F887::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 128));
$l4 = (namespace\__loadI64($l2 + 120));
if ((($l5 < 1))) { goto B250; }
namespace\f64(($l2 + 256) & 0xFFFFFFFF);
B250:
$l5 = (($l4 === 1)) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l3))[1]) * (360.0))))[1]) : 0;
goto B147;
B224:
$l5 = 0;
if ((($l4 < 1))) { goto B259; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B259:
$l4 = 0;
goto B147;
B151:
namespace\f45(72356059, 69);
namespace\__trap();
B150:
namespace\f45(72356059, 82);
namespace\__trap();
B149:
namespace\f45(72356059, 120);
namespace\__trap();
B148:
$l4 = (\is_int($v64 = $l5 + -4) ? $v64 : namespace\__add64($l5, -4));
if (((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B146; }
namespace\f67(($l2 + 96) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$l5 = (namespace\__loadI64($l2 + 112));
namespace\__storeI64($l2 + 296, $l5);
namespace\__storeI64($l2 + 288, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l2 + 280, (namespace\__loadI64($l2 + 96)));
if ((((namespace\__loadI64($l2 + 416)) < 1))) { goto B287; }
namespace\f64(($l2 + 400) & 0xFFFFFFFF);
B287:
F887::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 88));
$l4 = (namespace\__loadI64($l2 + 80));
if ((($l5 < 1))) { goto B298; }
namespace\f64(($l2 + 280) & 0xFFFFFFFF);
B298:
$l5 = (($l4 === 1)) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l3))[1]) * (0.9))))[1]) : 0;
B147:
$l1 = 0;
if ((($l4 !== 1))) { goto B34; }
if (((((int)(((\unpack('e', \pack('q', ($l5 & 9223372036854775807)))[1]) <= (90.0)))) === 0))) { goto B34; }
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI328($l0 + 8, 2);
goto B35;
B146:
namespace\f45(72356059, 102);
namespace\__trap();
B35:
$l1 = 1;
B34:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 448) & 0xFFFFFFFF;
}
}
