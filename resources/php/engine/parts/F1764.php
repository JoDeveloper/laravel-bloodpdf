<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1764 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadF64($l7 + 8));
if ((($l9 != (0.0)))) { goto B6; }
if ((((namespace\__loadF64($l7)) != (0.0)))) { goto B6; }
$l3 = (namespace\__loadI328U($l7 + 41));
if ((((namespace\__loadI328U($l7 + 40)) !== 1))) { goto B16; }
if (((($l3 & 1) === 0))) { goto B5; }
B16:
if (((($l0 & 1) === 0))) { goto B23; }
if (((namespace\__loadI328U($l4)) & 1)) { goto B23; }
if (((($l3 & 1) === 0))) { goto B23; }
namespace\__storeI328($l2 + 41, 1);
B23:
namespace\__storeI328($l2 + 40, 0);
namespace\__storeI64($l2 + 24, 0);
goto B5;
B6:
if ((((namespace\__loadI328U($l4)) !== 1))) { goto B40; }
$l10 = (namespace\__loadF64($l5));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B44; }
$t16 = namespace\__loadF64($l3);
namespace\__storeF64($l3, $l10 + $t16);
B44:
namespace\__storeI64($l5, 0);
goto B39;
B40:
namespace\__storeI64($l5, 0);
if (((($l1 & 1) === 0))) { goto B38; }
B39:
F1768::run($l2, $l7);
goto B37;
B38:
$l10 = (namespace\__loadF64($l6));
if ((($l10 == (0.0)))) { goto B62; }
namespace\__copy($__bloodpdfEngineM, $l8, $l7, 48);
namespace\__storeI3216($l2 + 40, 1);
namespace\__storeI64($l2 + 32, 0);
namespace\__storeF64($l2 + 24, $l10);
namespace\__storeF64($l2 + 16, $l10);
namespace\__storeF64($l2 + 8, $l10);
namespace\__storeF64($l2, $l10);
namespace\__storeI64($l6, 0);
$t20 = namespace\__loadF64($l3);
namespace\__storeF64($l3, $l10 + $t20);
namespace\__storeI328($l8 + 41, 0);
F1768::run($l2, $l8);
goto B37;
B62:
if (((($l0 & 1) === 0))) { goto B81; }
$l5 = (namespace\__loadI328U($l2 + 41));
namespace\__copy($__bloodpdfEngineM, $l2, $l7, 48);
if ((($l5 === 0))) { goto B37; }
namespace\__storeI3216($l2 + 40, 256);
goto B37;
B81:
namespace\__copy($__bloodpdfEngineM, $l2, $l7, 41);
namespace\__storeI328($l2 + 41, 0);
namespace\__storeI32($l2 + 42, (namespace\__loadI32($l7 + 42)));
namespace\__storeI3216($l2 + 46, (namespace\__loadI3216U($l7 + 46)));
B37:
namespace\__storeI328($l4, 1);
$t26 = namespace\__loadF64($l3);
namespace\__storeF64($l3, $l9 + $t26);
B5:
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
}
}
