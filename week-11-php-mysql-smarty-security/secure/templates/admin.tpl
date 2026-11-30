{extends file="layout.tpl"}

{block name="title"}Администрация - {$smarty.block.parent}{/block}

{block name="content"}
    <h2>Потребители</h2>
    <table class="data-table">
        <tr><th>Име</th><th>Роля</th><th>Регистриран</th><th>Снимки</th></tr>
        {foreach $users as $user}
            <tr>
                <td>{$user.username}</td>
                <td>{$user.role}</td>
                <td>{$user.created_at}</td>
                <td>{$user.photo_count}</td>
            </tr>
        {/foreach}
    </table>

    <h2>Последни събития по сигурността</h2>
    {* Данните от лога също се екранират - в него има въведени от потребителите имена *}
    <table class="data-table">
        <tr><th>Време</th><th>Събитие</th><th>IP адрес</th><th>Потребител / подробности</th></tr>
        {foreach $securityEvents as $event}
            <tr>
                <td>{$event.time|default:''}</td>
                <td>{$event.event|default:''}</td>
                <td>{$event.ip|default:''}</td>
                <td>{$event.username|default:$event.page|default:''}</td>
            </tr>
        {foreachelse}
            <tr><td colspan="4">Няма записани събития.</td></tr>
        {/foreach}
    </table>
{/block}
