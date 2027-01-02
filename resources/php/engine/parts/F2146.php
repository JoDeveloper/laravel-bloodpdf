<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2146 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 8);
$l3 = (namespace\__loadI64($l1 + 4624));
$l4 = 52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B16; }
$l5 = 0.0;
$l6 = ((namespace\__loadI32($l1 + 4616)) + $l4) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) !== 1))) { goto B22; }
$l5 = (namespace\__loadF64((($l6 + 4294967276) & 0xFFFFFFFF)));
B22:
$l7 = (namespace\__loadF64((($l6 + 4294967268) & 0xFFFFFFFF)));
$l6 = (namespace\f69(($l2 + 8) & 0xFFFFFFFF, 16, 1727714873));
namespace\__storeF64($l6 + 8, $l5);
namespace\__storeF64($l6, $l7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 56) & 0xFFFFFFFF;
continue 1;
}
B16:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 8)));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
