<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1092 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 24) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 88, $l5);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 24)));
F284::run($l4, ($l4 + 72) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 16));
$l7 = (namespace\__loadI64($l4 + 8));
$l8 = (namespace\__loadI32($l4 + 4));
$l9 = (namespace\__loadI32($l4));
if ((($l5 < 1))) { goto B27; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
B27:
$l10 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 52, $l8);
namespace\__storeI32($l4 + 48, $l9);
namespace\__storeI64($l4 + 64, $l6);
namespace\__storeI64($l4 + 56, $l7);
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
if ((($l7 !== 11))) { goto B42; }
$l9 = ($l8) ? (($l4 + 48) & 0xFFFFFFFF) : $l9;
if (((namespace\f21($l9, 1051192, 11)))) { goto B47; }
if ((($l6 < 1))) { goto B52; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B52:
namespace\__storeI64($l10, 0);
namespace\__storeI328($l0 + 24, 5);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI328($l0, 1);
goto B37;
B47:
if (((namespace\f21($l9, 1051168, 11)))) { goto B63; }
if ((($l6 < 1))) { goto B67; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B67:
namespace\__storeI64($l10, 0);
namespace\__storeI328($l0 + 24, 6);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI328($l0, 1);
goto B37;
B63:
if (((namespace\f21($l9, 1051180, 11)))) { goto B41; }
if ((($l6 < 1))) { goto B81; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B81:
namespace\__storeI64($l10, 0);
namespace\__storeI328($l0 + 24, 7);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI328($l0, 1);
goto B37;
B42:
if (((($l3 & 1) === 0))) { goto B96; }
if ((($l7 === 22))) { goto B94; }
if ((($l7 === 14))) { goto B92; }
if ((($l7 !== 7))) { goto B41; }
$l9 = (($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9;
if (((namespace\f21($l9, 1051196, 7)))) { goto B95; }
if ((($l6 < 1))) { goto B109; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B109:
namespace\__storeI64($l10, 0);
namespace\__storeI328($l0 + 24, 9);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI328($l0, 1);
goto B37;
B96:
if ((($l7 === 22))) { goto B94; }
if ((($l7 === 14))) { goto B92; }
if ((($l7 !== 7))) { goto B41; }
$l9 = (($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9;
B95:
if (((namespace\f21($l9, 1057008, 7)))) { goto B41; }
if ((($l6 >= 1))) { goto B93; }
goto B39;
B94:
if (((namespace\f21((($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9, 1059234, 22)))) { goto B41; }
if ((($l6 < 1))) { goto B39; }
B93:
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
goto B39;
B92:
$l9 = (int)(((namespace\f21((($l6 < -6917529027641081856)) ? (($l4 + 48) & 0xFFFFFFFF) : $l9, 1059242, 14)) === 0));
goto B40;
B41:
$l9 = 0;
B40:
if ((($l6 < 1))) { goto B150; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B150:
if ((($l9 === 0))) { goto B38; }
B39:
namespace\__storeI64($l10, 0);
namespace\__storeI328($l0 + 24, 10);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI328($l0, 1);
goto B37;
B38:
F927::run($l0, $l1, $l2);
B37:
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
