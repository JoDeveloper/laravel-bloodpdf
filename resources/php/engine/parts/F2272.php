<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2272 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\f65(($l6 + 40) & 0xFFFFFFFF, $l0);
$l7 = (namespace\__loadI64($l6 + 56));
namespace\__storeI64($l6 + 80, $l7);
namespace\__storeI64($l6 + 72, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l6 + 64, (namespace\__loadI64($l6 + 40)));
F1910::run(($l6 + 16) & 0xFFFFFFFF, ($l6 + 64) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 32));
$l9 = (namespace\__loadI64($l6 + 24));
$l10 = (namespace\__loadI32($l6 + 16));
if ((($l7 < 1))) { goto B26; }
namespace\f64(($l6 + 64) & 0xFFFFFFFF);
B26:
namespace\__storeI32($l6 + 92, 0);
$l7 = (namespace\__loadI64($l3 + 16));
$l11 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l6 + 104, $l8);
namespace\__storeI64($l6 + 96, $l9);
$l12 = (namespace\__loadI32($l3));
namespace\__storeI32($l6 + 88, $l10);
$l13 = (int)(($l8 < -6917529027641081856));
$l10 = ($l13) ? (($l6 + 88) & 0xFFFFFFFF) : $l10;
$l9 = ($l13) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$l13 = (int)(($l7 < -6917529027641081856));
if ((($l9 !== (($l13) ? (((($l7 >> 56) & 255)) & 31) : $l11)))) { goto B44; }
if ((($l9 === 0))) { goto B49; }
if (((namespace\f21($l10, ($l13) ? $l3 : $l12, ($l9 & 0xFFFFFFFF))))) { goto B44; }
B49:
$l1 = 0.0;
if ((($l8 < 1))) { goto B43; }
namespace\f64(($l6 + 88) & 0xFFFFFFFF);
goto B43;
B44:
if ((($l9 !== 6))) { goto B62; }
if (((namespace\f21($l10, 1053886, 6)))) { goto B62; }
if ((($l8 < 1))) { goto B68; }
namespace\f64(($l6 + 88) & 0xFFFFFFFF);
B68:
$l1 = $l1 * (0.5);
goto B43;
B62:
$l7 = (namespace\__loadI64($l4 + 16));
$t20 = namespace\__loadI64($l4 + 8);
$l3 = (int)(($l7 < -6917529027641081856));
if ((($l9 === (($l3) ? (((($l7 >> 56) & 255)) & 31) : $t20)))) { goto B77; }
$l3 = 0;
goto B76;
B77:
if (((((int)(($l9 === 0))) === 0))) { goto B87; }
$l3 = 1;
goto B76;
B87:
$t23 = namespace\__loadI32($l4);
$l3 = (int)(((namespace\f21($l10, ($l3) ? $l4 : $t23, ($l9 & 0xFFFFFFFF))) === 0));
B76:
if ((($l8 < 1))) { goto B97; }
namespace\f64(($l6 + 88) & 0xFFFFFFFF);
B97:
if (($l3)) { goto B43; }
F2097::run($l6, $l0, $l1, $l2, $l5);
$t27 = namespace\__loadF64($l6 + 8);
$l1 = (((namespace\__loadI64($l6)) === 0)) ? (0.0) : $t27;
B43:
$__bloodpdfEngineG0 = ($l6 + 112) & 0xFFFFFFFF;
return $l1;
}
}
