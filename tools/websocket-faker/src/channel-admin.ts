import Channel from './channel';

export default class ChannelCharacter extends Channel {
    handlers = {
        'bootAdminDashboard': (connection, _data) => {
            this.sendMessageToConnection(connection, 'bootAdminDashboard', {
                formsForReview:['test', 'test2']
            });
        }
    }
}
