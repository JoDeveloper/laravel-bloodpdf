<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1956 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineG0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
if (((($l2 & 255) !== 1))) { goto B8; }
$l10 = 0.0;
$l5 = (namespace\__loadF64($l15 + 24));
$t2 = namespace\__loadF64($l15 + 8);
$t3 = $l3 - $l5;
$l3 = $t2;
$l7 = (namespace\__loadF64($l16 + 24));
$l18 = (namespace\__loadF64($l16 + 8));
$l19 = (($t3 - $l3) - $l7) - $l18;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B12; }
$l10 = $l19;
if ((($l19 != (0.0)))) { goto B12; }
$l10 = 0.0;
B12:
if (((($l8 & 255) === 0))) { goto B31; }
$t9 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$l12 = (namespace\__loadF64($l15));
$l11 = (namespace\__loadF64($l15 + 16));
$l19 = (namespace\__loadF64($l16));
$l20 = (namespace\__loadF64($l16 + 16));
$l9 = (F1188::run($t9, $l9, $l12, $l11, $l19, $l20));
goto B30;
B31:
$l9 = (($l12 > (0.001))) ? (namespace\__fdiv($l10, $l12)) : $l11;
$l20 = (namespace\__loadF64($l16 + 16));
$l19 = (namespace\__loadF64($l16));
$l11 = (namespace\__loadF64($l15 + 16));
$l12 = (namespace\__loadF64($l15));
B30:
$l13 = (F510::run($l1, $l10, $l13, $l3, $l5, $l18, $l7));
$l14 = (F1113::run($l1, $l9, $l14, $l12, $l11, $l19, $l20));
goto B7;
B8:
if (((($l4 & 255) !== 1))) { goto B63; }
if (((($l6 & 255) !== 1))) { goto B63; }
$t23 = namespace\__loadF64($l15 + 8);
$t24 = namespace\__loadF64($l15 + 24);
$t25 = namespace\__loadF64($l16 + 8);
$t26 = namespace\__loadF64($l16 + 24);
$l13 = (F510::run($l1, $l5, $l13, $t23, $t24, $t25, $t26));
$t28 = namespace\__loadF64($l15);
$t29 = namespace\__loadF64($l15 + 16);
$t30 = namespace\__loadF64($l16);
$t31 = namespace\__loadF64($l16 + 16);
$l14 = (F1113::run($l1, $l7, $l14, $t28, $t29, $t30, $t31));
goto B7;
B63:
if (((($l4 & 255) !== 1))) { goto B82; }
$t34 = namespace\__loadF64($l15 + 8);
$t35 = namespace\__loadF64($l15 + 24);
$t36 = namespace\__loadF64($l16 + 8);
$t37 = namespace\__loadF64($l16 + 24);
$l13 = (F510::run($l1, $l5, $l13, $t34, $t35, $t36, $t37));
$t39 = namespace\__loadF64($l15);
$t40 = namespace\__loadF64($l15 + 16);
$t41 = namespace\__loadF64($l16);
$t42 = namespace\__loadF64($l16 + 16);
$l14 = (F1113::run($l1, (($l12 > (0.001))) ? (namespace\__fdiv($l13, $l12)) : $l11, $l14, $t39, $t40, $t41, $t42));
goto B7;
B82:
if (((($l6 & 255) !== 1))) { goto B99; }
$t45 = namespace\__loadF64($l15);
$t46 = namespace\__loadF64($l15 + 16);
$t47 = namespace\__loadF64($l16);
$t48 = namespace\__loadF64($l16 + 16);
$l14 = (F1113::run($l1, $l7, $l14, $t45, $t46, $t47, $t48));
$t50 = namespace\__loadF64($l15 + 8);
$t51 = namespace\__loadF64($l15 + 24);
$t52 = namespace\__loadF64($l16 + 8);
$t53 = namespace\__loadF64($l16 + 24);
$l13 = (F510::run($l1, (($l12 > (0.001))) ? ($l12 * $l14) : $l10, $l13, $t50, $t51, $t52, $t53));
goto B7;
B99:
namespace\f508(($l17 + 48) & 0xFFFFFFFF, ($l1 + 1496) & 0xFFFFFFFF, $l13);
$l3 = 0.0;
if ((((namespace\__loadI64($l17 + 48)) !== 1))) { goto B118; }
$t57 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t58 = namespace\__loadI64($l17 + 56);
$t59 = namespace\__loadF64($l15 + 8);
$t60 = namespace\__loadF64($l15 + 24);
$t61 = namespace\__loadF64($l16 + 8);
$t62 = namespace\__loadF64($l16 + 24);
$l3 = (F509::run($t57, \unpack('e', \pack('q', $t58))[1], $t59, $t60, $t61, $t62));
B118:
namespace\f508(($l17 + 32) & 0xFFFFFFFF, ($l1 + 1520) & 0xFFFFFFFF, $l13);
$l5 = 1000000000.0;
if ((((namespace\__loadI64($l17 + 32)) !== 1))) { goto B133; }
$l5 = $l3;
$t66 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t67 = namespace\__loadI64($l17 + 40);
$t68 = namespace\__loadF64($l15 + 8);
$t69 = namespace\__loadF64($l15 + 24);
$t70 = namespace\__loadF64($l16 + 8);
$t71 = namespace\__loadF64($l16 + 24);
$l13 = (F509::run($t66, \unpack('e', \pack('q', $t67))[1], $t68, $t69, $t70, $t71));
if ((($l3 > $l13))) { goto B133; }
$l5 = $l3;
if ((($l13 != $l13))) { goto B133; }
if ((($l3 == $l13))) { goto B151; }
$l5 = $l13;
goto B133;
B151:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B133:
namespace\f508(($l17 + 16) & 0xFFFFFFFF, ($l1 + 1544) & 0xFFFFFFFF, $l14);
$l13 = 0.0;
if ((((namespace\__loadI64($l17 + 16)) !== 1))) { goto B161; }
$t78 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t79 = namespace\__loadI64($l17 + 24);
$t80 = namespace\__loadF64($l15);
$t81 = namespace\__loadF64($l15 + 16);
$t82 = namespace\__loadF64($l16);
$t83 = namespace\__loadF64($l16 + 16);
$l13 = (F1188::run($t78, \unpack('e', \pack('q', $t79))[1], $t80, $t81, $t82, $t83));
B161:
namespace\f508($l17, ($l1 + 1568) & 0xFFFFFFFF, $l14);
$l14 = 1000000000.0;
if ((((namespace\__loadI64($l17)) !== 1))) { goto B176; }
$l14 = $l13;
$t87 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t88 = namespace\__loadI64($l17 + 8);
$t89 = namespace\__loadF64($l15);
$t90 = namespace\__loadF64($l15 + 16);
$t91 = namespace\__loadF64($l16);
$t92 = namespace\__loadF64($l16 + 16);
$l9 = (F1188::run($t87, \unpack('e', \pack('q', $t88))[1], $t89, $t90, $t91, $t92));
if ((($l13 > $l9))) { goto B176; }
$l14 = $l13;
if ((($l9 != $l9))) { goto B176; }
if ((($l13 == $l9))) { goto B194; }
$l14 = $l9;
goto B176;
B194:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
B176:
if (((((int)(($l12 > (0.001)))) === 0))) { goto B208; }
$l16 = (int)(($l10 > $l5));
if ((($l16 === 0))) { goto B215; }
if ((($l11 > $l14))) { goto B214; }
B215:
$l15 = (int)(($l10 < $l3));
if ((($l15 === 0))) { goto B222; }
if ((($l11 < $l13))) { goto B213; }
B222:
if ((($l16 === 0))) { goto B212; }
if (((((int)(($l11 < $l13))) === 0))) { goto B212; }
goto B204;
B214:
$l7 = 0.001;
$l9 = 0.001;
if ((($l10 < (0.001)))) { goto B237; }
$l9 = 0.001;
if ((($l10 != $l10))) { goto B237; }
$l9 = $l10;
if ((($l10 != (0.001)))) { goto B237; }
$l9 = 0.001;
B237:
$l10 = namespace\__fdiv($l5, $l9);
if ((($l11 < (0.001)))) { goto B249; }
if ((($l11 != $l11))) { goto B249; }
$l7 = $l11;
if ((($l11 != (0.001)))) { goto B249; }
$l7 = 0.001;
B249:
if (((((int)(($l10 <= (namespace\__fdiv($l14, $l7))))) === 0))) { goto B259; }
$l11 = namespace\__fdiv($l5, $l12);
if ((($l13 > $l11))) { goto B204; }
if ((($l11 != $l11))) { goto B204; }
if ((($l13 != $l11))) { goto B203; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
goto B203;
B259:
$l10 = $l12 * $l14;
if ((($l3 > $l10))) { goto B206; }
if ((($l10 != $l10))) { goto B206; }
if ((($l3 != $l10))) { goto B207; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
goto B207;
B213:
$l7 = 0.001;
$l9 = 0.001;
if ((($l10 < (0.001)))) { goto B284; }
$l9 = 0.001;
if ((($l10 != $l10))) { goto B284; }
$l9 = $l10;
if ((($l10 != (0.001)))) { goto B284; }
$l9 = 0.001;
B284:
$l10 = namespace\__fdiv($l3, $l9);
if ((($l11 < (0.001)))) { goto B296; }
if ((($l11 != $l11))) { goto B296; }
$l7 = $l11;
if ((($l11 != (0.001)))) { goto B296; }
$l7 = 0.001;
B296:
if (((((int)(($l10 <= (namespace\__fdiv($l13, $l7))))) === 0))) { goto B306; }
$l10 = $l12 * $l13;
if ((($l5 < $l10))) { goto B204; }
if ((($l10 != $l10))) { goto B204; }
if ((($l5 != $l10))) { goto B211; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
goto B211;
B306:
$l11 = namespace\__fdiv($l3, $l12);
if ((($l14 < $l11))) { goto B206; }
if ((($l11 != $l11))) { goto B206; }
if ((($l14 != $l11))) { goto B205; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B205;
B212:
if ((($l15 === 0))) { goto B329; }
if ((($l11 > $l14))) { goto B206; }
B329:
if ((($l16 === 0))) { goto B335; }
$l11 = namespace\__fdiv($l5, $l12);
if ((($l13 > $l11))) { goto B204; }
if ((($l11 != $l11))) { goto B204; }
if ((($l13 != $l11))) { goto B203; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
goto B203;
B335:
if ((($l15 === 0))) { goto B348; }
$l11 = namespace\__fdiv($l3, $l12);
if ((($l14 < $l11))) { goto B206; }
if ((($l11 != $l11))) { goto B206; }
if ((($l14 != $l11))) { goto B205; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B205;
B348:
if (((((int)(($l11 > $l14))) === 0))) { goto B361; }
$l10 = $l12 * $l14;
if ((($l3 > $l10))) { goto B206; }
if ((($l10 != $l10))) { goto B206; }
if ((($l3 != $l10))) { goto B207; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
goto B207;
B361:
if (((((int)(($l11 < $l13))) === 0))) { goto B202; }
$l10 = $l12 * $l13;
if ((($l5 < $l10))) { goto B204; }
if ((($l10 != $l10))) { goto B204; }
if ((($l5 != $l10))) { goto B211; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
B211:
$l11 = $l13;
goto B202;
B208:
$l10 = (namespace\f372($l10, $l3, $l5));
$l11 = (namespace\f372($l11, $l13, $l14));
goto B202;
B207:
$l11 = $l14;
goto B202;
B206:
$l11 = $l14;
B205:
$l10 = $l3;
goto B202;
B204:
$l11 = $l13;
B203:
$l10 = $l5;
B202:
$l14 = 0.0;
$l13 = 0.0;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B408; }
$l13 = $l10;
if ((($l10 != (0.0)))) { goto B408; }
$l13 = 0.0;
B408:
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B7; }
$l14 = 0.0;
if ((($l11 == (0.0)))) { goto B7; }
$l14 = $l11;
B7:
namespace\__storeF64($l0 + 8, $l14);
namespace\__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l17 + 64) & 0xFFFFFFFF;
}
}
