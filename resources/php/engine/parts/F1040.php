<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1040 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((((namespace\__loadF64($l1 + 2928)) <= (0.001)))) { goto B14; }
if (((namespace\__loadI328U((($l1 + 1464) & 0xFFFFFFFF))))) { goto B14; }
if ((((namespace\__loadI328U((($l1 + 1488) & 0xFFFFFFFF))) === 0))) { goto B13; }
B14:
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B12;
B13:
namespace\f552(($l6 + 48) & 0xFFFFFFFF, ($l1 + 1544) & 0xFFFFFFFF, $l3);
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = (namespace\__loadI64($l6 + 48));
if ((($l10 !== 1))) { goto B35; }
$t8 = namespace\__loadI64($l6 + 56);
$t9 = F1041::run($l1, \unpack('e', \pack('q', $t8))[1], $l4, $l5);
$l9 = \unpack('q', \pack('e', $t9))[1];
$l7 = 1;
B35:
namespace\f552(($l6 + 32) & 0xFFFFFFFF, ($l1 + 1568) & 0xFFFFFFFF, $l3);
$l11 = 0;
$l12 = (namespace\__loadI64($l6 + 32));
if ((($l12 !== 1))) { goto B47; }
$t12 = namespace\__loadI64($l6 + 40);
$t13 = F1041::run($l1, \unpack('e', \pack('q', $t12))[1], $l4, $l5);
$l8 = \unpack('q', \pack('e', $t13))[1];
$l11 = 1;
B47:
namespace\f552(($l6 + 16) & 0xFFFFFFFF, ($l1 + 1520) & 0xFFFFFFFF, $l2);
$l13 = (int)(((namespace\__loadI64($l6 + 16)) !== 1));
$l7 = ($l13) ? $l7 : 0;
if (($l13)) { goto B61; }
if ((($l10 !== 1))) { goto B61; }
$t17 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t18 = namespace\__loadI64($l6 + 24);
$t19 = namespace\__loadF64($l4 + 8);
$t20 = namespace\__loadF64($l4 + 24);
$t21 = namespace\__loadF64($l5 + 8);
$t22 = namespace\__loadF64($l5 + 24);
$l3 = (F553::run($t17, \unpack('e', \pack('q', $t18))[1], $t19, $t20, $t21, $t22));
$l14 = \unpack('e', \pack('q', $l9))[1];
if ((($l3 > $l14))) { goto B66; }
if ((($l3 != $l3))) { goto B66; }
if ((($l3 == $l14))) { goto B80; }
$l14 = $l3;
goto B66;
B80:
$l14 = \unpack('e', \pack('q', ($l9 | (\unpack('q', \pack('e', $l3))[1]))))[1];
B66:
$l9 = \unpack('q', \pack('e', $l14))[1];
$l7 = 1;
B61:
namespace\f552($l6, ($l1 + 1496) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI64($l6)) !== 1))) { goto B95; }
if ((($l12 === 1))) { goto B94; }
$l11 = 0;
goto B92;
B95:
$l11 = ($l7) ? 0 : $l11;
if ((($l7 === 0))) { goto B92; }
if ((($l12 !== 1))) { goto B92; }
goto B93;
B94:
$t32 = namespace\__loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t33 = namespace\__loadI64($l6 + 8);
$t34 = namespace\__loadF64($l4 + 8);
$t35 = namespace\__loadF64($l4 + 24);
$t36 = namespace\__loadF64($l5 + 8);
$t37 = namespace\__loadF64($l5 + 24);
$l3 = (F553::run($t32, \unpack('e', \pack('q', $t33))[1], $t34, $t35, $t36, $t37));
$l2 = \unpack('e', \pack('q', $l8))[1];
if ((($l3 < $l2))) { goto B111; }
if ((($l3 != $l3))) { goto B111; }
if ((($l3 == $l2))) { goto B125; }
$l2 = $l3;
goto B111;
B125:
$l2 = \unpack('e', \pack('q', ($l8 & (\unpack('q', \pack('e', $l3))[1]))))[1];
B111:
$l8 = \unpack('q', \pack('e', $l2))[1];
if (($l7)) { goto B93; }
$l11 = 1;
goto B92;
B93:
$l11 = 1;
if (((((int)(((\unpack('e', \pack('q', $l8))[1]) < (\unpack('e', \pack('q', $l9))[1])))) === 0))) { goto B92; }
$l8 = $l9;
B92:
namespace\__storeI64($l0 + 24, $l8);
namespace\__storeI64($l0 + 16, $l11);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0, $l7);
B12:
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
