<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1068 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if (((((int)(($l3 === 0))) === 0))) { goto B5; }
namespace\__zero24($l0);
goto B4;
B5:
namespace\f93(($l2 + 8) & 0xFFFFFFFF, $l3);
namespace\f180(($l2 + 8) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 8)));
B4:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
