<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1109 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 24) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 64, $l4);
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 24)));
F884::run($l3, ($l3 + 48) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 16));
$l6 = (namespace\__loadI64($l3 + 8));
$l7 = (namespace\__loadI32($l3 + 4));
$l8 = (namespace\__loadI32($l3));
if ((($l4 < 1))) { goto B29; }
namespace\f64(($l3 + 48) & 0xFFFFFFFF);
B29:
namespace\__storeI32($l3 + 108, $l7);
namespace\__storeI32($l3 + 104, $l8);
namespace\__storeI64($l3 + 120, $l5);
namespace\__storeI64($l3 + 112, $l6);
$l7 = 0;
$l9 = (int)(($l5 < -6917529027641081856));
if ((((($l9) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 6))) { goto B39; }
$l7 = (int)(((namespace\f21(($l9) ? (($l3 + 104) & 0xFFFFFFFF) : $l8, 1055962, 6)) === 0));
B39:
if ((($l5 < 1))) { goto B46; }
namespace\f64(($l3 + 104) & 0xFFFFFFFF);
B46:
if ((($l7 === 0))) { goto B52; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI328($l1 + 16, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1, 0);
namespace\__storeI328($l0, 1);
goto B51;
B52:
F889::run(($l3 + 72) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI328U($l3 + 72)) === 1))) { goto B63; }
namespace\__storeI328($l0, 0);
goto B51;
B63:
$l10 = (namespace\__loadF64($l3 + 88));
$l11 = (namespace\__loadF64($l3 + 80));
$t17 = ((namespace\__loadI328U($l3 + 96)) + 4294967295) & 0xFFFFFFFF;
if ($t17 === 0) { goto B76; } elseif ($t17 === 1) { goto B77; } elseif ($t17 === 2) { goto B78; } else { goto B79; }
B79:
namespace\__storeI328($l0, 0);
goto B51;
B78:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeF64($l0 + 16, $l10);
namespace\__storeF64($l0 + 8, $l11);
namespace\__storeI328($l0, 1);
goto B51;
B77:
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B75; }
namespace\__storeI328($l0 + 24, 1);
namespace\__storeF64($l0 + 16, $l10);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 1);
goto B51;
B76:
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B74; }
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l11);
namespace\__storeI328($l0, 1);
goto B51;
B75:
namespace\__storeI328($l0, 0);
goto B51;
B74:
namespace\__storeI328($l0, 0);
B51:
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
