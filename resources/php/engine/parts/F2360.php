<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2360 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 16) & 0xFFFFFFFF, $l0);
$l3 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 56, $l3);
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l2 + 16)));
F662::run($l2, ($l2 + 40) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 8));
$l5 = (namespace\__loadI64($l2));
if ((($l3 < 1))) { goto B21; }
namespace\f64(($l2 + 40) & 0xFFFFFFFF);
B21:
if ((($l5 !== 0))) { goto B26; }
$l6 = \unpack('e', \pack('q', $l4))[1];
$t7 = $l6;
$l6 = \abs($l6);
$l1 = (namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l6))[1]))) ? $l1 : ((($l6 == (INF))) ? $l1 : $t7);
B26:
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l1;
}
}
