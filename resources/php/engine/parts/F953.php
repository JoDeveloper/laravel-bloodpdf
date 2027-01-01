<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F953 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadI328U($l1 + 336)) === 0))) { goto B9; }
$t2 = namespace\__loadF64($l5);
$t3 = namespace\__loadF64($l5 + 16);
$t4 = namespace\__loadF64($l6);
$t5 = namespace\__loadF64($l6 + 16);
F1518::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l4, (($t2 + $t3) + $t4) + $t5);
$l8 = (namespace\__loadI64($l7 + 56));
$l9 = (namespace\__loadI64($l7 + 48));
goto B8;
B9:
namespace\f569(($l7 + 32) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 40));
$l9 = (namespace\__loadI64($l7 + 32));
B8:
if (((($l0 & 1) === 0))) { goto B31; }
if ((($l9 !== 1))) { goto B34; }
$t12 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t13 = namespace\__loadF64($l5);
$t14 = namespace\__loadF64($l5 + 16);
$t15 = namespace\__loadF64($l6);
$t16 = namespace\__loadF64($l6 + 16);
$l3 = (F1187::run($t12, \unpack('e', \pack('q', $l8))[1], $t13, $t14, $t15, $t16));
if ((($l2 > $l3))) { goto B34; }
if ((($l3 != $l3))) { goto B34; }
if ((($l2 == $l3))) { goto B48; }
$l2 = $l3;
goto B34;
B48:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B34:
namespace\f569($l7, ($l1 + 1544) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7)) !== 1))) { goto B57; }
$t23 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t24 = namespace\__loadI64($l7 + 8);
$t25 = namespace\__loadF64($l5);
$t26 = namespace\__loadF64($l5 + 16);
$t27 = namespace\__loadF64($l6);
$t28 = namespace\__loadF64($l6 + 16);
$l4 = (F1187::run($t23, \unpack('e', \pack('q', $t24))[1], $t25, $t26, $t27, $t28));
if ((($l2 > $l4))) { goto B57; }
if ((($l4 != $l4))) { goto B57; }
if ((($l2 == $l4))) { goto B73; }
$l2 = $l4;
goto B57;
B73:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B57:
$l4 = 0.0;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B30; }
$l4 = $l2;
if ((($l2 != (0.0)))) { goto B30; }
$l4 = 0.0;
goto B30;
B31:
if ((($l9 !== 1))) { goto B90; }
$t36 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$l2 = (namespace\__loadF64($l5));
$l3 = (namespace\__loadF64($l5 + 16));
$l10 = (namespace\__loadF64($l6));
$l11 = (namespace\__loadF64($l6 + 16));
$t41 = F1187::run($t36, \unpack('e', \pack('q', $l8))[1], $l2, $l3, $l10, $l11);
$l4 = (F1120::run($l1, $t41, $l4, $l2, $l3, $l10, $l11));
goto B30;
B90:
$t43 = namespace\__loadF64($l5 + 8);
$t44 = namespace\__loadF64($l5 + 24);
$t45 = namespace\__loadF64($l6 + 8);
$t46 = namespace\__loadF64($l6 + 24);
F1479::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l3, $t43, $t44, $t45, $t46);
if ((((namespace\__loadI64($l7 + 16)) === 0))) { goto B112; }
$l3 = (F1540::run($l1, $l3, $l5, $l6));
if (((namespace\__loadI328U((($l1 + 1560) & 0xFFFFFFFF))))) { goto B118; }
if (((F919::run($l1)) & 1)) { goto B118; }
if ((($l3 > $l2))) { goto B118; }
if ((($l2 != $l2))) { goto B118; }
if ((($l3 == $l2))) { goto B129; }
$l3 = $l2;
goto B118;
B129:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B118:
$t57 = namespace\__loadF64($l5);
$t58 = namespace\__loadF64($l5 + 16);
$t59 = namespace\__loadF64($l6);
$t60 = namespace\__loadF64($l6 + 16);
$l4 = (F1120::run($l1, $l3, $l4, $t57, $t58, $t59, $t60));
goto B30;
B112:
$t62 = namespace\__loadF64($l5);
$t63 = namespace\__loadF64($l5 + 16);
$t64 = namespace\__loadF64($l6);
$t65 = namespace\__loadF64($l6 + 16);
$l4 = (F1120::run($l1, $l2, $l4, $t62, $t63, $t64, $t65));
B30:
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
return $l4;
}
}
