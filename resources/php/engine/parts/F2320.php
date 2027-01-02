<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2320 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l0 + 3088));
if ((($l6 === 0))) { goto B6; }
$l7 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B13; }
namespace\__store24($l5 + 8, 0, $l6, $l7);
F767::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2872189141);
$l7 = (namespace\__loadI32($l5 + 8));
$l6 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l5 + 24)), $l6, $l7);
B13:
$l0 = ($l7 + 1000) & 0xFFFFFFFF;
F382::run($l0);
namespace\__copy($__bloodpdfEngineM, $l0, $l1, 280);
$l0 = ($l7 + 2552) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l7 + 2568)) === 0))) { goto B36; }
namespace\f80((namespace\__loadI6432U($l0)));
B36:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
$l2 = ($l7 + 1280) & 0xFFFFFFFF;
namespace\f689($l2);
namespace\__copy($__bloodpdfEngineM, $l2, $l3, 128);
$l7 = ($l7 + 1408) & 0xFFFFFFFF;
namespace\f689($l7);
namespace\__copy($__bloodpdfEngineM, $l7, $l4, 128);
goto B5;
B6:
namespace\f689($l4);
namespace\f689($l3);
if ((((namespace\__loadI64($l2 + 16)) === 0))) { goto B59; }
namespace\f80((namespace\__loadI6432U($l2)));
B59:
F382::run($l1);
B5:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
