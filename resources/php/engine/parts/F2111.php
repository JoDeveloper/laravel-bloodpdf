<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2111 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (\is_int($v64 = $l2 * 3) ? $v64 : namespace\__mul64($l2, 3));
$l5 = (\is_int($v64 = $l4 + 3) ? $v64 : namespace\__add64($l4, 3));
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
if ((!namespace\__ltu64(((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1), $l5))) { goto B4; }
namespace\f48(1174235274, 5);
namespace\__trap();
B4:
namespace\f574(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l5, 0, 2348470549);
$l1 = (namespace\__loadI32($l3 + 12));
$l2 = (namespace\__loadI64($l3 + 16));
$l4 = (namespace\__loadI64($l3 + 24));
namespace\__storeI32($l0, (namespace\__loadI32($l3 + 8)));
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l1);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
