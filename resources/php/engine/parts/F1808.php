<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1808 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = (namespace\__loadI32($l0 + 4936));
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l2 > $l1))) { goto B1; }
namespace\__storeI32($l0 + 4936, $l2);
if (($l2)) { goto B8; }
if ((((namespace\__loadI64($l0 + 3440)) === 0))) { goto B8; }
$l2 = ($l0 + 3352) & 0xFFFFFFFF;
namespace\f689($l2);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 128);
$t5 = namespace\__loadI32($l0 + 4568);
$t6 = namespace\__loadI64($l0 + 4576);
$t7 = namespace\__loadI64($l0 + 4584);
F513::run($t5, $t6, $t7);
namespace\__zero24($l0 + 4568);
B8:
return;
B1:
namespace\f45(460290205, 4);
namespace\__trap();
}
}
