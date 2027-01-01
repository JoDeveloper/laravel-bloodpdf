<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1363 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadI32($l1 + 4640)) <= 255))) { goto B21; }
F679::run($l0, 2, 0);
goto B20;
B21:
$t2 = namespace\__loadI64($l1 + 2648);
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B31; }
$l9 = (namespace\__loadI328U((((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF)));
F872::run(($l7 + 32) & 0xFFFFFFFF, ($l1 + 2496) & 0xFFFFFFFF, $l3);
$l10 = (namespace\__loadI64($l7 + 48));
namespace\__storeI64($l7 + 312, $l10);
$l11 = (namespace\__loadI64($l7 + 40));
namespace\__storeI64($l7 + 304, $l11);
namespace\__storeI32($l7 + 300, (namespace\__loadI32($l7 + 36)));
$l12 = (namespace\__loadI32($l7 + 32));
namespace\__storeI32($l7 + 296, $l12);
if (((((F1229::run(($l7 + 296) & 0xFFFFFFFF, $l9)) & 1) === 0))) { goto B51; }
if ((($l10 < 1))) { goto B55; }
namespace\f64(($l7 + 296) & 0xFFFFFFFF);
B55:
F1230::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
goto B20;
B51:
$l9 = (int)(($l10 < -6917529027641081856));
if ((((($l9) ? (((($l10 >> 56) & 255)) & 31) : $l11) !== 3))) { goto B63; }
if (((namespace\f21(($l9) ? (($l7 + 296) & 0xFFFFFFFF) : $l12, 1057259, 3)))) { goto B63; }
if ((($l10 < 1))) { goto B70; }
namespace\f64(($l7 + 296) & 0xFFFFFFFF);
B70:
F1231::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
goto B20;
B63:
$l9 = (F1232::run(($l7 + 296) & 0xFFFFFFFF));
if ((($l10 < 1))) { goto B80; }
namespace\f64(($l7 + 296) & 0xFFFFFFFF);
B80:
if (((($l9 & 1) === 0))) { goto B85; }
F1233::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
goto B20;
B85:
$l10 = (namespace\__loadI64($l1 + 4352));
$l9 = 0;
F2126::run($l1, $l3, 0);
$t21 = namespace\__loadI64($l1 + 2432);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B95; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B95:
$t25 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B30; }
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 3035)) !== 9))) { goto B106; }
F1235::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0, 0, 0.0);
goto B20;
B106:
F143::run(($l7 + 264) & 0xFFFFFFFF, $l9, $l4);
F144::run(($l7 + 232) & 0xFFFFFFFF, $l9);
F551::run(($l7 + 200) & 0xFFFFFFFF, $l9, $l4);
$l13 = (namespace\__loadF64($l7 + 272));
$l14 = (namespace\__loadF64($l7 + 288));
$l15 = (namespace\__loadF64($l7 + 240));
$l16 = (namespace\__loadF64($l7 + 256));
$l17 = (namespace\__loadF64($l7 + 208));
$l18 = (namespace\__loadF64($l7 + 224));
F1637::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l9, ($l9 + 1448) & 0xFFFFFFFF, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l19 = $l15 + ($l16 + ($l14 + $l13));
if ((((namespace\__loadI64($l7 + 16)) !== 1))) { goto B132; }
$t38 = namespace\__loadI64($l7 + 24);
$l20 = \unpack('e', \pack('q', $t38))[1];
goto B28;
B132:
if (((((int)(((namespace\__loadF64($l9 + 2928)) > (0.001)))) === 0))) { goto B29; }
namespace\f552($l7, ($l9 + 1472) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7)) !== 1))) { goto B29; }
$t43 = namespace\__loadI64($l7 + 8);
$l20 = (F1718::run($l9, \unpack('e', \pack('q', $t43))[1], $l5, ($l7 + 264) & 0xFFFFFFFF, ($l7 + 232) & 0xFFFFFFFF));
goto B28;
B31:
namespace\f48(724132716, 12);
namespace\__trap();
B30:
namespace\f48(724132716, 79);
namespace\__trap();
B29:
F943::run(($l7 + 160) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l20 = 0.0;
$l21 = 0.0;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B161; }
$l21 = $l18;
if ((($l18 != (0.0)))) { goto B161; }
$l21 = 0.0;
B161:
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B169; }
$l20 = $l17;
if ((($l17 != (0.0)))) { goto B169; }
$l20 = 0.0;
B169:
$l22 = 0.0;
$t49 = namespace\__loadF64($l7 + 160);
$l23 = $l21 + $l20;
$l20 = $t49 - $l23;
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B178; }
$l22 = $l20;
if ((($l20 != (0.0)))) { goto B178; }
$l22 = 0.0;
B178:
$l20 = $l22;
$l21 = (namespace\__loadF64($l7 + 168)) - $l23;
if ((($l22 > $l21))) { goto B190; }
$l20 = $l22;
if ((($l21 != $l21))) { goto B190; }
if ((($l22 == $l21))) { goto B198; }
$l20 = $l21;
goto B190;
B198:
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B190:
$l21 = 0.0;
$l23 = $l4 - $l23;
if (((((int)(($l23 >= (0.0)))) === 0))) { goto B207; }
$l21 = $l23;
if ((($l23 != (0.0)))) { goto B207; }
$l21 = 0.0;
B207:
if ((($l22 > $l21))) { goto B216; }
if ((($l22 == $l21))) { goto B219; }
$l22 = $l21;
goto B216;
B219:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B216:
if ((($l22 < $l20))) { goto B227; }
if ((($l20 != $l20))) { goto B227; }
if ((($l22 == $l20))) { goto B232; }
$l22 = $l20;
goto B227;
B232:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
B227:
$l20 = 0.0;
$l22 = $l22 - $l19;
if (((((int)(($l22 >= (0.0)))) === 0))) { goto B28; }
$l20 = $l22;
if ((($l22 != (0.0)))) { goto B28; }
$l20 = 0.0;
B28:
$t65 = F1537::run($l1, $l2, $l3, $l9, $l20, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l4 = $l19 + $t65;
$l9 = (namespace\__loadI328U($l9 + 3035));
if ((($l9 !== 5))) { goto B251; }
F1236::run($l0, $l1, $l2, $l3, ($l4 + $l18) + $l17, $l5, $l6, 1, $l4, 0, 0.0);
goto B20;
B251:
$l22 = ($l4 + $l18) + $l17;
if ((($l9 !== 7))) { goto B260; }
F1237::run($l0, $l1, $l2, $l3, $l22, $l5, $l6, 1, $l4, 0, 0.0);
goto B20;
B260:
F557::run(($l7 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l22, $l5, $l6, 1, $l4);
F2124::run($l1, $l10);
namespace\__storeI328($l7 + 158, 2);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 56) & 0xFFFFFFFF, 104);
B20:
$__bloodpdfEngineG0 = ($l7 + 320) & 0xFFFFFFFF;
}
}
