<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2773 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2747::run(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t0 = __loadF64($l3 + 16);
$t1 = __loadF64($l3 + 24);
F2772::run($l3, (\unpack('q', \pack('e', ($l2 + (6755399441055744.0))))[1]) & 3, $t0, $t1);
$t2 = __loadF64($l3);
$l2 = $t2;
$t3 = __loadF64($l3 + 8);
__storeF64($l0 + 8, $t3);
__storeF64($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
