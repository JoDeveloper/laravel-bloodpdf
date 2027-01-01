<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2284 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 2864));
if ((($l3 === 0))) { goto B8; }
$l4 = (namespace\__loadI32($l1 + 2856));
if ((((namespace\__loadI64($l1 + 2872)) !== 0))) { goto B15; }
namespace\__store24($l2 + 568, 0, $l3, $l4);
F738::run(($l2 + 568) & 0xFFFFFFFF, $l3, $l3, 3537575279);
$l4 = (namespace\__loadI32($l2 + 568));
$l3 = (namespace\__loadI64($l2 + 576));
namespace\__store24($l1 + 2856, (namespace\__loadI64($l2 + 584)), $l3, $l4);
B15:
F290::run(($l2 + 568) & 0xFFFFFFFF);
$l1 = ($l4 + 976) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 280);
namespace\__copy($__bloodpdfEngineM, $l1, ($l2 + 568) & 0xFFFFFFFF, 280);
$l3 = (namespace\__loadI64($l4 + 2528));
namespace\__storeI64($l4 + 2528, 0);
$l5 = (namespace\__loadI64($l4 + 2536));
namespace\__storeI64($l4 + 2536, 0);
$l6 = (namespace\__loadI64($l4 + 2544));
namespace\__storeI64($l4 + 2544, 0);
namespace\__storeI64($l2 + 288, $l3);
namespace\__storeI64($l2 + 296, $l5);
namespace\__storeI64($l2 + 304, $l6);
$l1 = ($l4 + 1256) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 312) & 0xFFFFFFFF, $l1, 128);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 128);
$l4 = ($l4 + 1384) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 440) & 0xFFFFFFFF, $l4, 128);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 128);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 560);
goto B7;
B8:
namespace\__storeI328($l0, 0);
B7:
$__bloodpdfEngineG0 = ($l2 + 848) & 0xFFFFFFFF;
}
}
