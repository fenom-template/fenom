<?php

namespace Fenom;


class CommentTest extends TestCase
{

    /**
     * @dataProvider providerScalars
     */
    public function testInline($tpl_val)
    {
        $this->assertRender("before {* $tpl_val *} after", "before  after");
        $this->assertRender("before {* {{$tpl_val}} {{$tpl_val}} *} after", "before  after");
        $this->assertRender("before {*{{$tpl_val}}*} after", "before  after");
    }

    public function testError()
    {
        $this->execError('{* ', 'Fenom\Error\CompileException', "Unclosed comment block in line");
    }

    /**
     * @dataProvider providerScalars
     */
    public function testMultiLine($tpl_val)
    {
        $this->assertRender(
            "before-1\nbefore-2 {* before-3\nbefore-4 $tpl_val after-1\nafter-2 *} after-3\nafter-4{* dummy *}\nafter-5",
            "before-1\nbefore-2  after-3\nafter-4\nafter-5"
        );
    }

    /**
     * The tag source is copied into a PHP comment of the compiled code.
     * A "*" "/" in the tag must not end that comment.
     */
    public function testTagSourceCannotCloseCompiledComment()
    {
        $this->fenom->setOptions(\Fenom::DENY_NATIVE_FUNCS);
        $this->assertRender(
            "{'*/ echo strrev(\"tset\"); /*'}",
            '*/ echo strrev("tset"); /*'
        );
        $this->assertRender("{'a */ b'}", 'a */ b');
    }

    /**
     * The template name is copied into PHP comments of the compiled code too.
     */
    public function testTemplateNameCannotCloseCompiledComment()
    {
        $name = 'name*/ echo "injected"; /*';
        $tpl  = $this->fenom->compileCode('{"ok"}', $name);
        $this->assertSame('ok', $tpl->fetch(array()));

        $echoes = 0;
        foreach (token_get_all($tpl->getTemplateCode()) as $token) {
            if (is_array($token) && $token[0] === T_ECHO) {
                $echoes++;
            }
        }
        $this->assertSame(1, $echoes, 'only the template\'s own echo is code');
    }

    /**
     * {parent} puts the block name into a PHP comment of the compiled code.
     */
    public function testBlockNameCannotCloseCompiledComment()
    {
        $this->fenom->setOptions(\Fenom::DENY_NATIVE_FUNCS);
        $this->assertRender(
            "{block '*/ echo strrev(\"tset\"); /*'}a{parent}b{/block}",
            'ab'
        );
    }

}