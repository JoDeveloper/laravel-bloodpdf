<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2891 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2865::run(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t0 = namespace\__loadF64($l3 + 16);
$t1 = namespace\__loadF64($l3 + 24);
F2890::run($l3, (\unpack('q', \pack('e', ($l2 + (6755399441055744.0))))[1]) & 3, $t0, $t1);
$l2 = (namespace\__loadF64($l3));
namespace\__storeF64($l0 + 8, (namespace\__loadF64($l3 + 8)));
namespace\__storeF64($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
